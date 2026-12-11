{{-- Комментарии к объекту: список и форма добавления --}}
<section id="comments" class="mt-5 col-lg-8">
    <h2 class="h4 page-title mb-3">
        <i class="fa-solid fa-comments me-1"></i>
        Комментарии ({{ $winner->comments->count() }})
    </h2>

    @forelse ($winner->comments as $comment)
        {{-- Комментарий от друга: зелёная рамка, светлый фон и значок «друг» --}}
        @php $fromFriend = $friendIds->contains($comment->user_id); @endphp

        <div class="card mb-2 @if ($fromFriend) border-success border-2 bg-success-subtle @endif">
            <div class="card-body py-2">
                <div class="d-flex justify-content-between small text-secondary mb-1">
                    <span>
                        <a href="{{ route('users.show', $comment->user) }}">{{ $comment->user->name }}</a>
                        @if ($fromFriend)
                            <span class="badge text-bg-success ms-1">
                                <i class="fa-solid fa-user-group"></i> друг
                            </span>
                        @endif
                        @if ($comment->user_id === Auth::id())
                            <span class="text-secondary">(вы)</span>
                        @endif
                    </span>
                    <span>{{ $comment->created_at->format('d.m.Y H:i') }}</span>
                </div>
                {{-- e() экранирует HTML, nl2br сохраняет переносы строк --}}
                <p class="mb-0">{!! nl2br(e($comment->body)) !!}</p>
            </div>
        </div>
    @empty
        <p class="text-secondary">Комментариев пока нет.</p>
    @endforelse

    @auth
        <form method="POST" action="{{ route('comments.store', $winner) }}" class="mt-3">
            @csrf
            <label for="body" class="form-label">Ваш комментарий</label>
            <textarea id="body" name="body" rows="3" maxlength="1000" required
                      class="form-control @error('body') is-invalid @enderror">{{ old('body') }}</textarea>
            @error('body')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <button type="submit" class="btn btn-accent mt-2">Отправить</button>
        </form>
    @else
        <p class="mt-3">
            <a href="{{ route('login') }}">Войдите</a>, чтобы оставить комментарий.
        </p>
    @endauth
</section>