
                            @forelse(($prod03RecentNotifications ?? []) as $notification)
                                <div class="app-notification-item {{ $notification->read_at ? '' : 'is-unread' }}">
                                    <span class="app-notification-dot"></span>
                                    <div class="app-notification-body">
                                        <strong>{{ str_replace('_', ' ', $notification->data['event'] ?? 'Update') }}</strong>
                                        <p>{{ $notification->data['message'] ?? 'Ada pembaruan pekerjaan.' }}</p>
                                        <small>{{ $notification->created_at?->diffForHumans() }}</small>

                                        @if(!$notification->read_at)
                                            <form method="POST" action="{{ route('prod03.notifications.read', $notification->id) }}">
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
                                </div>
                            @empty
                                <div class="app-notification-empty">
                                    <strong>Belum ada notifikasi</strong>
                                    <small>Notifikasi terbaru akan muncul di sini.</small>
                                </div>
                            @endforelse
