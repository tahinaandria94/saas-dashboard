@php
    $profilePhotoUrl = $user->profile_photo_path
        ? \Illuminate\Support\Facades\Storage::disk('public')->url($user->profile_photo_path)
        : null;
@endphp

<section>
    <header>
        <h2 class="text-lg font-semibold text-slate-900">Photo de profil</h2>
        <p class="mt-1 text-sm text-slate-500">Ajoutez une image pour personnaliser votre compte Sublytic.</p>
    </header>

    <div class="mt-6 flex flex-col gap-6 sm:flex-row sm:items-center" x-data="{ preview: null }">
        <div class="flex h-24 w-24 shrink-0 items-center justify-center overflow-hidden rounded-full bg-slate-100 ring-4 ring-slate-50">
            @if ($profilePhotoUrl)
                <img x-show="!preview" src="{{ $profilePhotoUrl }}" alt="Photo de profil actuelle" class="h-full w-full object-cover">
            @endif
            <template x-if="preview">
                <img :src="preview" alt="Aperçu de la photo de profil" class="h-full w-full object-cover">
            </template>
            <x-material-icon x-show="!preview" name="person" class="h-10 w-10 text-[40px] text-slate-400" />
        </div>

        <div class="min-w-0 flex-1">
            <form method="POST" action="{{ route('profile.photo.update') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label for="profile_photo" class="block text-sm font-medium text-slate-700">Choisir une image</label>
                    <input
                        id="profile_photo"
                        name="profile_photo"
                        type="file"
                        accept="image/jpeg,image/png,image/webp"
                        required
                        x-ref="profilePhoto"
                        @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null"
                        class="mt-2 block w-full cursor-pointer rounded-xl border border-slate-200 bg-white text-sm text-slate-600 file:mr-4 file:border-0 file:bg-blue-50 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-blue-700 hover:file:bg-blue-100 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                    <p class="mt-1.5 text-xs text-slate-400">JPG, PNG ou WEBP · 2 Mo maximum</p>
                    @error('profile_photo', 'profilePhoto')
                        <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        Enregistrer la photo
                    </button>
                    @if ($profilePhotoUrl)
                        <button
                            type="submit"
                            form="delete-profile-photo"
                            class="rounded-xl px-3 py-2.5 text-sm font-medium text-slate-500 transition hover:bg-slate-100 hover:text-slate-800"
                        >
                            Supprimer la photo
                        </button>
                    @endif
                </div>
            </form>

            @if ($profilePhotoUrl)
                <form id="delete-profile-photo" method="POST" action="{{ route('profile.photo.delete') }}" class="hidden">
                    @csrf
                    @method('DELETE')
                </form>
            @endif

            @if (session('status') === 'profile-photo-updated')
                <p class="mt-3 text-sm font-medium text-emerald-700">Photo de profil mise à jour.</p>
            @elseif (session('status') === 'profile-photo-deleted')
                <p class="mt-3 text-sm font-medium text-emerald-700">Photo de profil supprimée.</p>
            @endif
        </div>
    </div>
</section>
