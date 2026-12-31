<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\MarketEnquiry;
use App\Models\RepairRequest;
use App\Models\User;
use App\Support\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CommunityController extends Controller
{
    public function home()
    {
        $latestListings = Listing::published()->latest()->take(3)->get();

        return view('home', compact('latestListings'));
    }

    public function artisanIndex(Request $request)
    {
        $artisans = User::whereIn('account_type', ['artisan', 'workshop'])
            ->when($request->filled('q'), fn ($q) => $q->where('name', 'like', '%'.$request->q.'%'))
            ->when($request->filled('craft'), fn ($q) => $q->where('craft', $request->craft))
            ->when($request->filled('area'), fn ($q) => $q->where('area', $request->area))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('artisans.index', compact('artisans'));
    }

    public function artisanShow(int $id)
    {
        $artisan = User::whereIn('account_type', ['artisan', 'workshop'])->findOrFail($id);

        return view('artisans.show', compact('artisan'));
    }

    public function requestForm()
    {
        return view('requests.create');
    }

    public function requestStore(Request $request)
    {
        $data = $request->validate([
            'artisan_id' => [
                'nullable',
                Rule::notIn([Auth::id()]),
                Rule::exists('users', 'id')->whereIn('account_type', ['artisan', 'workshop']),
            ],
            'craft' => ['required', Rule::in(array_keys(config('amar.crafts')))],
            'area' => ['required', Rule::in(config('amar.areas'))],
            'item_type' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'min:10', 'max:3000'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:5120', 'dimensions:max_width=5000,max_height=5000'],
        ]);

        $imagePath = null;
        if ($request->hasFile('photo')) {
            $imagePath = Photo::store($request->file('photo'), 'repair-photos/'.Auth::id(), 'local');
        }

        RepairRequest::create([
            'user_id' => Auth::id(),
            'artisan_id' => $data['artisan_id'] ?? null,
            'craft' => $data['craft'],
            'area' => $data['area'],
            'item_type' => $data['item_type'],
            'description' => $data['description'],
            'image_path' => $imagePath,
            'status' => 'new',
        ]);

        return redirect()->route('dashboard', ['tab' => 'requests'])->with('status', 'تم حفظ طلب التصليح بنجاح!');
    }

    public function claim(int $id)
    {
        /** @var User $user */
        $user = Auth::user();
        abort_unless($user->isArtisanOrWorkshop(), 403);

        $taken = RepairRequest::whereKey($id)
            ->whereNull('artisan_id')
            ->where('status', 'new')
            ->where('craft', $user->craft)
            ->where('area', $user->area)
            ->where('user_id', '!=', $user->id)
            ->update(['artisan_id' => $user->id]);

        abort_unless($taken, 409);

        return back()->with('status', 'صار الطلب إلك.');
    }

    public function photo(int $id)
    {
        /** @var User $user */
        $user = Auth::user();
        $repair = RepairRequest::findOrFail($id);

        $allowed = $user->id === $repair->user_id || $user->id === $repair->artisan_id || $user->is_admin;
        abort_unless($allowed && $repair->image_path && Storage::disk('local')->exists($repair->image_path), 403);

        return Storage::disk('local')->response($repair->image_path);
    }

    public function requestUpdate(Request $request, int $id)
    {
        $repair = RepairRequest::findOrFail($id);
        abort_unless($repair->artisan_id === Auth::id(), 403);

        $data = $request->validate([
            'status' => ['required', Rule::in(['new', 'in_progress', 'completed'])],
            'artisan_reply' => ['nullable', 'string', 'max:2000'],
        ]);

        $order = ['new' => 1, 'in_progress' => 2, 'completed' => 3];
        if ($order[$data['status']] < $order[$repair->status]) {
            return back()->withErrors(['status' => 'لا يمكن إرجاع حالة الطلب لمرحلة سابقة.']);
        }

        $repair->update([
            'status' => $data['status'],
            'artisan_reply' => $data['artisan_reply'] ?? $repair->artisan_reply,
        ]);

        return back()->with('status', 'تم حفظ الحالة والرد.');
    }

    public function requestDestroy(int $id)
    {
        $repair = RepairRequest::findOrFail($id);
        abort_unless($repair->user_id === Auth::id() && $repair->status === 'new', 403);

        if ($repair->image_path) {
            Storage::disk('local')->delete($repair->image_path);
        }

        $repair->delete();

        return back()->with('status', 'تم إلغاء الطلب.');
    }

    public function enquire(Request $request, int $id)
    {
        $listing = Listing::findOrFail($id);
        abort_unless($listing->status === 'published' && $listing->user_id !== Auth::id(), 403);

        $data = $request->validate([
            'message' => ['required', 'string', 'min:5', 'max:2000'],
        ]);

        MarketEnquiry::create([
            'listing_id' => $listing->id,
            'user_id' => Auth::id(),
            'seller_id' => $listing->user_id,
            'message' => $data['message'],
        ]);

        return back()->with('status', 'تم إرسال رسالتك لصاحب الإعلان.');
    }

    public function reply(Request $request, int $id)
    {
        $enquiry = MarketEnquiry::findOrFail($id);
        abort_unless($enquiry->seller_id === Auth::id(), 403);

        $data = $request->validate([
            'reply' => ['required', 'string', 'max:2000'],
        ]);

        $enquiry->update(['reply' => $data['reply']]);

        return back()->with('status', 'تم حفظ الرد.');
    }

    public function dashboard(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();
        $tab = $request->query('tab', 'requests');

        $requests = RepairRequest::with(['user', 'artisan'])
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)->orWhere('artisan_id', $user->id);
                if ($user->isArtisanOrWorkshop()) {
                    $q->orWhere(fn ($o) => $o->whereNull('artisan_id')->where('status', 'new')
                        ->where('craft', $user->craft)->where('area', $user->area));
                }
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $listings = $user->listings()->latest()->get();

        $enquiries = MarketEnquiry::with(['listing', 'buyer'])
            ->where('user_id', $user->id)
            ->orWhere('seller_id', $user->id)
            ->latest()
            ->get();

        $isAdmin = (bool) $user->is_admin;

        return view('dashboard.index', compact('tab', 'requests', 'listings', 'enquiries', 'isAdmin'));
    }

    public function profileUpdate(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'regex:/^05[69]\d{7}$/'],
            'account_type' => ['required', Rule::in(['family', 'artisan', 'workshop'])],
            'area' => ['required', Rule::in(config('amar.areas'))],
            'craft' => ['nullable', 'required_if:account_type,artisan,workshop', Rule::in(array_keys(config('amar.crafts')))],
            'bio' => ['nullable', 'string', 'max:1500'],
        ]);

        if ($data['account_type'] !== $user->account_type && $user->hasActiveAssignedRepairs()) {
            return back()->withErrors(['account_type' => 'لا يمكن تغيير نوع الحساب لوجود طلبات تصليح نشطة مسندة إليك.']);
        }

        $user->update([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'account_type' => $data['account_type'],
            'area' => $data['area'],
            'craft' => in_array($data['account_type'], ['artisan', 'workshop']) ? ($data['craft'] ?? '') : '',
            'bio' => $data['bio'] ?? null,
        ]);

        return back()->with('status', 'تم حفظ الملف الشخصي.');
    }

    public function adminDashboard()
    {
        /** @var User $user */
        $user = Auth::user();
        abort_unless($user && $user->is_admin, 403);

        $stats = [
            'profiles' => User::count(),
            'requests' => RepairRequest::count(),
            'listings' => Listing::count(),
        ];

        $listings = Listing::latest()->paginate(20);

        return view('admin.index', compact('stats', 'listings'));
    }

    public function toggleListingStatus(int $id)
    {
        /** @var User $user */
        $user = Auth::user();
        abort_unless($user && $user->is_admin, 403);

        $listing = Listing::findOrFail($id);
        $listing->update([
            'status' => $listing->status === 'published' ? 'hidden' : 'published',
        ]);

        return back()->with('status', 'تم تحديث حالة الإعلان.');
    }
}

