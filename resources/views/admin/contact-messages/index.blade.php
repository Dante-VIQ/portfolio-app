
<x-layouts::app :title="__('Contact enquiries')">
    <div class="flex flex-col gap-6 p-4 md:p-8">

        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold">Contact enquiries</h1>
                <p class="mt-1 text-sm text-neutral-500">
                    Review employment opportunities and client enquiries.
                </p>
            </div>

            <div class="rounded-xl border border-neutral-200 px-4 py-3 dark:border-neutral-700">
                <p class="text-xs text-neutral-500">Unread messages</p>
                <p class="text-2xl font-semibold">{{ $unreadCount }}</p>
            </div>
        </div>

        @if (session('success'))
            <div class="rounded-xl border border-green-500/30 bg-green-500/10 p-4 text-sm text-green-700 dark:text-green-300">
                {{ session('success') }}
            </div>
        @endif

        <form method="GET" class="flex flex-wrap items-end gap-3">
            <div>
                <label for="type" class="mb-1 block text-sm">Enquiry type</label>
                <select id="type" name="type"
                    class="rounded-lg border-neutral-300 bg-transparent text-sm dark:border-neutral-700">
                    <option value="">All types</option>
                    @foreach (['employment' => 'Employment', 'project' => 'Project', 'consultation' => 'Consultation', 'other' => 'Other'] as $value => $label)
                        <option value="{{ $value }}" @selected(request('type') === $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="status" class="mb-1 block text-sm">Status</label>
                <select id="status" name="status"
                    class="rounded-lg border-neutral-300 bg-transparent text-sm dark:border-neutral-700">
                    <option value="">All messages</option>
                    <option value="unread" @selected(request('status') === 'unread')>Unread</option>
                    <option value="read" @selected(request('status') === 'read')>Read</option>
                </select>
            </div>

            <button type="submit"
                class="rounded-lg bg-neutral-900 px-4 py-2 text-sm font-medium text-white dark:bg-white dark:text-neutral-900">
                Filter
            </button>

            <a href="{{ route('admin.contact-messages.index') }}"
                class="px-3 py-2 text-sm text-neutral-500 hover:text-neutral-900 dark:hover:text-white">
                Clear filters
            </a>
        </form>

        <div class="overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-neutral-100 text-neutral-600 dark:bg-neutral-800 dark:text-neutral-300">
                        <tr>
                            <th class="px-5 py-4">Sender</th>
                            <th class="px-5 py-4">Enquiry</th>
                            <th class="px-5 py-4">Subject</th>
                            <th class="px-5 py-4">Received</th>
                            <th class="px-5 py-4">Status</th>
                            <th class="px-5 py-4">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                        @forelse ($messages as $message)
                            <tr class="{{ $message->is_read ? '' : 'bg-emerald-500/[0.04]' }}">
                                <td class="px-5 py-4">
                                    <div class="font-medium">{{ $message->name }}</div>
                                    <div class="mt-1 text-xs text-neutral-500">{{ $message->email }}</div>
                                </td>

                                <td class="px-5 py-4 capitalize">
                                    {{ $message->enquiry_type }}
                                </td>

                                <td class="px-5 py-4">
                                    {{ $message->subject }}
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 text-neutral-500">
                                    {{ $message->created_at->format('d M Y, H:i') }}
                                </td>

                                <td class="px-5 py-4">
                                    @if ($message->is_read)
                                        <span class="text-neutral-500">Read</span>
                                    @else
                                        <span class="font-medium text-emerald-600 dark:text-emerald-400">Unread</span>
                                    @endif
                                </td>

                                <td class="px-5 py-4">
                                    <a href="{{ route('admin.contact-messages.show', $message) }}"
                                        class="font-medium text-blue-600 hover:underline dark:text-blue-400">
                                        Open
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-12 text-center text-neutral-500">
                                    No enquiries found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>
            {{ $messages->links() }}
        </div>
    </div>
</x-layouts::app>
