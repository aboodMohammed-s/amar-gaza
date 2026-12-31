@php $u = auth()->user(); @endphp
<form class="form-panel" method="POST" action="{{ route('profile.update') }}">
    @csrf @method('PATCH')
    <h2>ملفي الشخصي</h2>
    <label class="field">
        <span>الاسم</span>
        <input name="name" required maxlength="100" value="{{ old('name', $u->name) }}">
        @error('name')<span class="field-error">{{ $message }}</span>@enderror
    </label>
    <label class="field">
        <span>رقم الجوال (بيظهر للطرف التاني بالطلب)</span>
        <input name="phone" dir="ltr" inputmode="tel" value="{{ old('phone', $u->phone) }}" required>
        @error('phone')<span class="field-error">{{ $message }}</span>@enderror
    </label>
    <x-select label="نوع الحساب" name="account_type" :options="config('amar.account_types')" :selected="$u->account_type" required data-account-type />
    <x-select label="المنطقة" name="area" :options="config('amar.areas')" :selected="$u->area" required />
    <div data-craft-field>
        <x-select label="التخصص" name="craft" :options="array_keys(config('amar.crafts'))" :selected="$u->craft" />
    </div>
    <label class="field">
        <span>نبذة عنك أو عن ورشتك</span>
        <textarea name="bio" rows="4" maxlength="1500">{{ old('bio', $u->bio) }}</textarea>
        @error('bio')<span class="field-error">{{ $message }}</span>@enderror
    </label>
    <p class="form-small">ملفات الحرفيين والورش تظهر للزوار. تغيير نوع حسابك لا يمنح صلاحيات إدارة.</p>
    <button class="btn">حفظ الملف</button>
</form>
