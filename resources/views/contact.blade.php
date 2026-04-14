<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight reveal-down">
            Contact
        </h2>
    </x-slot>

    <div class="py-8 pro-surface">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="luxe-panel overflow-hidden sm:rounded-2xl reveal-up">
                <div class="p-6 space-y-1">
                    <form id="contact-form" method="POST" action="{{ route('contact.submit', ['locale' => app()->getLocale()]) }}">
                        @csrf

                        <div class="mb-4">
                            <label class="block mb-1 text-rose-100">Nom complet</label>
                            <input class="w-full rounded-xl px-3 py-2 input-anim luxe-input" name="full_name" required>
                        </div>

                        <div class="mb-4">
                            <label class="block mb-1 text-rose-100">Email</label>
                            <input type="email" class="w-full rounded-xl px-3 py-2 input-anim luxe-input" name="email" required>
                        </div>

                        <div class="mb-4">
                            <label class="block mb-1 text-rose-100">Téléphone</label>
                            <input class="w-full rounded-xl px-3 py-2 input-anim luxe-input" name="phone">
                        </div>

                        <div class="mb-4">
                            <label class="block mb-1 text-rose-100">Sujet</label>
                            <input class="w-full rounded-xl px-3 py-2 input-anim luxe-input" name="subject" required>
                        </div>

                        <div class="mb-4">
                            <label class="block mb-1 text-rose-100">Message</label>
                            <textarea class="w-full rounded-xl px-3 py-2 input-anim luxe-input" name="message" rows="4" required></textarea>
                        </div>

                        <button class="px-4 py-2 rounded-xl action-add btn-glow hover-lift" type="submit">
                            Envoyer
                        </button>
                    </form>

                    <div id="contact-success" class="mt-4 hidden p-3 rounded-xl border border-emerald-300/20 bg-emerald-500/10 text-emerald-100"></div>
                    <div id="contact-error" class="mt-4 hidden p-3 rounded-xl border border-red-300/20 bg-red-500/10 text-red-100"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const form = document.getElementById('contact-form');
        const success = document.getElementById('contact-success');
        const errorBox = document.getElementById('contact-error');

        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            const formData = new FormData(form);

            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value,
                },
                body: formData,
            });

            if (response.ok) {
                const data = await response.json();
                success.textContent = data.message;
                success.classList.remove('hidden');
                errorBox.classList.add('hidden');
                form.reset();
            } else {
                const data = await response.json().catch(() => ({ message: 'Une erreur est survenue.' }));
                errorBox.textContent = data.message || 'Une erreur est survenue.';
                errorBox.classList.remove('hidden');
                success.classList.add('hidden');
            }
        });
    </script>
</x-app-layout>
