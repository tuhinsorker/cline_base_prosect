{{-- Loaded into #editUserData on the user list --}}
<form id="editUserForm" class="js-user-form" action="{{ route('role.user.update', $user->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="id" value="{{ $user->id }}">
    @include('usermanagement::user-management._user-fields', ['user' => $user])

    <div class="-mx-5 mt-6 -mb-5 flex justify-end gap-3 border-t border-gray-100 px-5 py-4 sm:-mx-6 sm:px-6 dark:border-gray-800">
        <x-button type="button" variant="outline" data-modal-close>{{ __('language.close') }}</x-button>
        <x-button>{{ __('language.update') }}</x-button>
    </div>
</form>
