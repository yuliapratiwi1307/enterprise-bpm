
                        @forelse(($prod03RecentNotifications ?? []) as $notification)
                <div class="sms-notification__item
                    {{ $notification->read_at ? '' : 'is-unread' }}">

                    <span class="sms-notification__dot"></span>

                    <div class="sms-notification__body">
                        <strong>
                            {{ str_replace('_', ' ', $notification->data['event'] ?? 'Update') }}
                        </strong>
                        <p>
                            {{ $notification->data['message'] ?? 'Ada pembaruan pekerjaan.' }}
                        </p>
                        <small>
                            {{ $notification->created_at?->diffForHumans() }}
                        </small>
                    </div>

                    <details class="sms-notification__actions">
                        <summary aria-label="Tindakan notifikasi">⋮</summary>
                        <div>
                            @if(!$notification->read_at)
                                <form method="POST"
                                    action="{{ route('prod03.notifications.read', $notification->id) }}">
                                    @csrf
                                    <button type="submit">Tandai dibaca</button>
                                </form>
                            @endif
                            @if (((($notification->data['details']['module'] ?? null) === 'SJR') && in_array(($notification->data['details']['destination'] ?? ''), ['workspace','multi','technical','procurement'], true)) || !empty($notification->data['details']['design_request_id']))
                                <form method="POST" action="{{ route('prod03.notifications.read', $notification->id) }}">
                                    @csrf
                                    <button type="submit" name="open_job" value="1">Buka pekerjaan</button>
                                </form>
                            @endif
                        </div>
                    </details>
                </div>
            @empty
                <div class="sms-notification__empty">
                    <span>♧</span>
                    <strong>You're all caught up!</strong>
                    <small>Belum ada notifikasi terbaru.</small>
                </div>
            @endforelse
