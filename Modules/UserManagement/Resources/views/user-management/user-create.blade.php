<x-modal id="addUser" :title="__('language.new_user')" size="lg" static>
    <form id="userForm" class="js-user-form" action="{{ route('role.user.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('usermanagement::user-management._user-fields')
    </form>
    <x-slot:footer>
        <x-button type="button" variant="outline" data-modal-close>{{ __('language.close') }}</x-button>
        <x-button form="userForm">{{ __('language.save') }}</x-button>
    </x-slot:footer>
</x-modal>
