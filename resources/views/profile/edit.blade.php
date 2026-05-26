<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const statusClass = {
                success: 'mt-2 text-sm text-green-600',
                error: 'mt-2 text-sm text-red-600',
                info: 'mt-2 text-sm text-gray-600'
            };

            function showStatus(id, message, type) {
                const el = document.getElementById(id);
                if (!el) return;
                el.textContent = message;
                el.className = statusClass[type] || statusClass.info;
                el.classList.remove('hidden');
            }

            function hideStatus(id) {
                const el = document.getElementById(id);
                if (!el) return;
                el.textContent = '';
                el.classList.add('hidden');
            }

            function clearFormErrors(form) {
                form.querySelectorAll('.input-error').forEach(el => el.textContent = '');
                form.querySelectorAll('[id$="Error-name"], [id$="Error-email"], [id$="Error-current_password"], [id$="Error-password"], [id$="Error-password_confirmation"]').forEach(el => el.textContent = '');
            }

            function setFormErrors(form, errors, prefix) {
                Object.entries(errors).forEach(([field, messages]) => {
                    const errorEl = document.getElementById(prefix + field);
                    if (errorEl) {
                        errorEl.textContent = Array.isArray(messages) ? messages.join(' ') : messages;
                    }
                });
            }

            function updateProfileNameInNav() {
                const name = document.getElementById('name')?.value;
                if (!name) return;
                document.querySelectorAll('.profile-name').forEach(el => {
                    el.textContent = name;
                });
            }

            async function initAjaxForm(formId, statusId, errorPrefix, successMessage) {
                const form = document.getElementById(formId);
                if (!form) return;

                form.addEventListener('submit', async function (event) {
                    event.preventDefault();
                    hideStatus(statusId);
                    clearFormErrors(form);
                    showStatus(statusId, 'Saving, please wait...', 'info');

                    const methodInput = form.querySelector('input[name="_method"]');
                    const method = methodInput ? methodInput.value : form.method;
                    const action = form.action;
                    const body = new FormData(form);

                    try {
                        const response = await fetch(action, {
                            method: method.toUpperCase(),
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json'
                            },
                            body,
                            credentials: 'same-origin'
                        });

                        if (response.ok) {
                            showStatus(statusId, successMessage, 'success');
                            if (formId === 'profileForm') {
                                updateProfileNameInNav();
                            }
                            return;
                        }

                        if (response.status === 422) {
                            const data = await response.json();
                            setFormErrors(form, data.errors || {}, errorPrefix);
                            showStatus(statusId, 'Please fix the errors and try again.', 'error');
                            return;
                        }

                        const errorText = await response.text();
                        showStatus(statusId, 'An unexpected error occurred. Please try again.', 'error');
                        console.error('Profile form error:', response.status, errorText);
                    } catch (error) {
                        showStatus(statusId, 'Network error. Please refresh and try again.', 'error');
                        console.error('Profile form submit failed:', error);
                    }
                });
            }

            initAjaxForm('profileForm', 'profileStatus', 'profileError-', 'Profile saved successfully.');
            initAjaxForm('passwordForm', 'passwordStatus', 'passwordError-', 'Password updated successfully.');
        });
    </script>
</x-app-layout>
