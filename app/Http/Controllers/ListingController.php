<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\User;
use App\Support\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ListingController extends Controller
{
    public function index(Request $request)
    {
        $listings = Listing::with('user')
            ->published()
            ->when($request->filled('type'), fn ($q) => $q->where('listing_type', $request->type))
            ->when($request->filled('q'), fn ($q) => $q->where('title', 'like', '%' . $request->q . '%'))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('market.index', compact('listings'));
    }

    public function create()
    {
        return view('market.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'        => ['required', 'string', 'max:150'],
            'listing_type' => ['required', Rule::in(['sale', 'exchange', 'free'])],
            'area'         => ['required', Rule::in(config('amar.areas'))],
            'price'        => ['nullable', 'required_if:listing_type,sale', 'numeric', 'min:0.01', 'max:99999999'],
            'description'  => ['required', 'string', 'min:10', 'max:3000'],
            'photo'        => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:5120', 'dimensions:max_width=5000,max_height=5000'],
        ]);

        $imageUrl = null;
        if ($request->hasFile('photo')) {
            $imageUrl = Photo::store($request->file('photo'), 'listing-photos/' . Auth::id(), 'public');
        }

        $listing = Listing::create([
            'user_id'      => Auth::id(),
            'title'        => $data['title'],
            'description'  => $data['description'],
            'listing_type' => $data['listing_type'],
            'price'        => $data['listing_type'] === 'sale' ? ($data['price'] ?? 0) : 0,
            'area'         => $data['area'],
            'image_url'    => $imageUrl,
            'status'       => 'published',
        ]);

        return redirect()->route('market.show', $listing->id)->with('status', 'تم نشر إعلانك بنجاح!');
    }

    public function show(int $id)
    {
        /** @var User|null $user */
        $user = Auth::user();
        $item = Listing::with('user')->findOrFail($id);

        if ($item->status !== 'published') {
            abort_unless($user && ($user->id === $item->user_id || $user->is_admin), 404);
        }

        $owner = $item->user;

        return view('market.show', compact('item', 'owner'));
    }

    public function destroy(int $id)
    {
        /** @var User $user */
        $user = Auth::user();
        $listing = Listing::findOrFail($id);

        abort_unless($user->id === $listing->user_id || $user->is_admin, 403);

        if ($listing->image_url) {
            Storage::disk('public')->delete($listing->image_url);
        }

        $listing->delete();

        return redirect()->route('dashboard', ['tab' => 'listings'])->with('status', 'تم حذف الإعلان.');
    }
}
