@php
    $notifications = auth()->user()->unreadNotifications;
@endphp

<details class="notifications">
    <summary class="notifications-toggle">
        Уведомления

        <span class="notifications-count">
            {{ $notifications->count() }}
        </span>
    </summary>

    <div class="notifications-dropdown">

        <h3>Непрочитанные уведомления</h3>

        @forelse ($notifications as $notification)

            <form
                action="{{ route('notifications.read', [
                    'notification' => $notification->id
                ]) }}"
                method="POST"
                class="notification-item"
            >
                @csrf

                <button
                    type="submit"
                    class="notification-button"
                >
                    <span class="notification-message">
                        {{ $notification->data['message'] }}
                    </span>

                    <strong class="notification-title">
                        {{ $notification->data['title'] }}
                    </strong>

                    <span class="notification-date">
                        {{ $notification->created_at->format('d.m.Y H:i') }}
                    </span>
                </button>
            </form>

        @empty

            <p class="notifications-empty">
                Новых уведомлений нет.
            </p>

        @endforelse

    </div>
</details>