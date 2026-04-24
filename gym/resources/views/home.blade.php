<x-layouts.app :title="'IronCore - фитнес клуб'">
    <div class="min-h-screen bg-[#02045b] text-white">
        <header class="border-b border-white/10 bg-[#03054f]">
            <div class="mx-auto flex w-full max-w-6xl items-center justify-between px-4 py-4">
                <a href="/" class="flex items-center gap-2 text-sm font-bold">
                    <span class="rounded bg-orange-500 px-2 py-1 text-xs">⚡</span>
                    <span class="text-orange-400">IronCore</span>
                </a>
                <nav class="hidden items-center gap-6 text-sm md:flex">
                    <a href="#about" class="inline-flex items-center gap-2 text-slate-200 transition hover:text-orange-400"><x-icon name="dumbbell" class="h-6 w-6" />О нас</a>
                    <a href="#promotions" class="inline-flex items-center gap-2 text-slate-200 transition hover:text-orange-400"><x-icon name="bolt" class="h-6 w-6" />Акции</a>
                    <a href="#reviews" class="inline-flex items-center gap-2 text-slate-200 transition hover:text-orange-400"><x-icon name="star" class="h-6 w-6" />Отзывы</a>
                    <a href="#contacts" class="inline-flex items-center gap-2 text-slate-200 transition hover:text-orange-400"><x-icon name="location" class="h-6 w-6" />Контакты</a>
                </nav>
                <a href="#feedback" class="rounded bg-orange-500 px-4 py-2 text-xs font-semibold uppercase tracking-wide transition hover:bg-orange-400">Записаться</a>
            </div>
        </header>

        <section class="relative border-b border-white/10">
            <div class="absolute inset-0 bg-cover bg-center opacity-35" style="background-image:url('https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=1800&q=80');"></div>
            <div class="absolute inset-0 bg-[#080a5a]/70"></div>
            <div class="relative mx-auto w-full max-w-6xl px-4 py-16 md:py-24">
                <p class="text-xs uppercase tracking-[0.2em] text-orange-300">IronCore World Fitness</p>
                <h1 class="mt-5 max-w-xl text-3xl font-bold leading-tight md:text-5xl">Твой путь к идеальному телу начинается здесь</h1>
                <p class="mt-4 max-w-xl text-sm text-slate-200 md:text-base">Лучшие тренеры, премиальное оборудование и среда, в которой комфортно начинать и расти.</p>
                <div class="mt-7 flex flex-wrap gap-3">
                    <a href="#feedback" class="rounded bg-orange-500 px-5 py-2.5 text-sm font-semibold transition hover:bg-orange-400">Записаться бесплатно</a>
                    <a href="#products" class="rounded border border-white/40 px-5 py-2.5 text-sm font-semibold transition hover:bg-white/10">Узнать больше</a>
                </div>
            </div>
        </section>

        <main class="mx-auto w-full max-w-6xl space-y-14 px-4 py-12 md:space-y-16 md:py-16">
            <section id="about" class="grid gap-6 md:grid-cols-[1.1fr_1fr] md:items-center">
                <div>
                    <h2 class="text-3xl font-bold leading-tight">Место, где рождается <span class="text-orange-400">сила</span><br>и результат</h2>
                    <p class="mt-4 max-w-xl text-sm leading-relaxed text-slate-200">{{ $about?->description }}</p>
                </div>
                <img src="{{ $about?->image }}" alt="О клубе" class="h-64 w-full rounded-lg object-cover md:h-72">
            </section>

            <section id="promotions">
                <h2 class="text-3xl font-bold">Акции и специальные предложения</h2>
                <div class="mt-6 grid gap-4 md:grid-cols-3">
                    @foreach($promotions as $promotion)
                        <article class="rounded bg-[#060a66] p-4 shadow-lg shadow-black/20">
                            <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-orange-500/20 text-orange-400">
                                <x-icon name="bolt" class="h-6 w-6" />
                            </div>
                            <h3 class="mt-3 text-sm font-semibold">{{ $promotion->title }}</h3>
                            <p class="mt-2 text-xs leading-relaxed text-slate-300">{{ $promotion->description }}</p>
                        </article>
                    @endforeach
                </div>
            </section>

            <section id="products">
                <h2 class="text-3xl font-bold">Абонементы и программы</h2>
                <div class="mt-6 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                    @foreach($productCards as $card)
                        @php($image = $card->image ? (str_starts_with($card->image, 'http') ? $card->image : asset('storage/'.$card->image)) : 'https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&w=900&q=80')
                        <article class="overflow-hidden rounded bg-[#060a66] shadow-lg shadow-black/20">
                            <img src="{{ $image }}" alt="{{ $card->title }}" class="h-28 w-full object-cover">
                            <div class="p-3">
                                <h3 class="text-sm font-semibold uppercase">{{ $card->title }}</h3>
                                <p class="mt-2 text-xs text-slate-300">{{ $card->description }}</p>
                                <p class="mt-3 text-sm font-bold text-orange-400">{{ number_format((float) $card->price, 0, ',', ' ') }} ₽</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>

            <section>
                <p class="text-center text-xs uppercase tracking-[0.2em] text-orange-300">Преимущества</p>
                <h2 class="mt-2 text-center text-2xl font-bold md:text-3xl">Почему выбирают <span class="text-orange-400">IronCore</span></h2>
                <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach($advantages as $advantage)
                        <article class="rounded bg-[#060a66] p-4 shadow-lg shadow-black/20">
                            <div class="flex items-center justify-between">
                                <span class="flex h-12 w-12 items-center justify-center rounded-lg bg-orange-500/20 text-orange-400">
                                    <x-icon name="dumbbell" class="h-6 w-6" />
                                </span>
                                <span class="text-2xl font-bold text-white/30">0{{ $loop->iteration }}</span>
                            </div>
                            <h3 class="mt-3 text-sm font-semibold">{{ $advantage->title }}</h3>
                            <p class="mt-2 text-xs text-slate-300">{{ $advantage->description }}</p>
                        </article>
                    @endforeach
                </div>
            </section>

            <section id="contacts">
                <h2 class="inline-flex items-center gap-2 text-3xl font-bold text-orange-400"><x-icon name="address-book" class="h-10 w-10" />Контакты</h2>
                <div class="mt-6 grid gap-4 md:grid-cols-3">
                    @foreach($contacts as $contact)
                        <article class="rounded bg-[#060a66] p-4 shadow-lg shadow-black/20">
                            <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-orange-500/20 text-orange-400">
                                @if($contact->icon === 'map-pin')
                                    <x-icon name="location" class="h-6 w-6" />
                                @elseif($contact->icon === 'phone')
                                    <x-icon name="phone" class="h-6 w-6" />
                                @elseif($contact->icon === 'envelope')
                                    <x-icon name="envelope" class="h-6 w-6" />
                                @else
                                    <x-icon name="location" class="h-6 w-6" />
                                @endif
                            </div>
                            <p class="mt-3 text-xs uppercase text-slate-300">{{ $contact->label }}</p>
                            <p class="mt-2 text-sm">{{ $contact->value }}</p>
                        </article>
                    @endforeach
                </div>
            </section>

            <section id="reviews">
                <h2 class="text-center text-2xl font-bold md:text-3xl"><x-icon name="comment" class="mr-2 inline h-10 w-10 text-orange-400" />Что говорят наши клиенты</h2>
                <div class="mt-6 grid gap-4 md:grid-cols-3">
                    @foreach($reviews as $review)
                        <article class="rounded bg-[#060a66] p-5 shadow-lg shadow-black/20">
                            <p class="text-sm tracking-wide text-orange-400">{{ str_repeat('★', $review->rating) }}</p>
                            <p class="mt-2 text-xs text-slate-300">{{ $review->text }}</p>
                            <p class="mt-4 text-sm font-semibold">{{ $review->author }}</p>
                            <p class="text-xs text-slate-400">{{ $review->position }}</p>
                        </article>
                    @endforeach
                </div>
            </section>

            <section id="feedback" class="rounded border border-white/10 bg-[#060a66] p-5 md:p-6">
                <h2 class="inline-flex items-center gap-2 text-2xl font-bold"><x-icon name="paper-plane" class="h-10 w-10 text-orange-400" />Записаться на консультацию</h2>
                @if(session('status'))
                    <div class="mt-3 rounded bg-emerald-500/20 p-2 text-sm text-emerald-100">{{ session('status') }}</div>
                @endif
                <form action="{{ route('feedback.store') }}" method="post" class="mt-4 grid gap-3 md:grid-cols-3">
                    @csrf
                    <input id="name" name="name" value="{{ old('name') }}" placeholder="Ваше имя" class="rounded border border-white/15 bg-[#03074e] px-3 py-2 text-sm" required>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="Email" class="rounded border border-white/15 bg-[#03074e] px-3 py-2 text-sm" required>
                    <button class="rounded bg-orange-500 px-4 py-2 text-sm font-semibold transition hover:bg-orange-400">Отправить</button>
                    <textarea id="message" name="message" rows="3" placeholder="Сообщение" class="md:col-span-3 rounded border border-white/15 bg-[#03074e] px-3 py-2 text-sm" required>{{ old('message') }}</textarea>
                </form>
                @error('name') <p class="mt-2 text-xs text-red-300">{{ $message }}</p> @enderror
                @error('email') <p class="mt-2 text-xs text-red-300">{{ $message }}</p> @enderror
                @error('message') <p class="mt-2 text-xs text-red-300">{{ $message }}</p> @enderror
            </section>
        </main>

        <footer class="mt-14 border-t border-white/10">
            <div class="mx-auto grid w-full max-w-6xl gap-6 px-4 py-8 md:grid-cols-4">
                <div>
                    <p class="inline-flex items-center gap-2 text-base font-bold text-orange-400"><x-icon name="fire" class="h-8 w-8" />IronCore</p>
                    <p class="mt-2 text-xs text-slate-300">Современный фитнес-клуб с продуманными программами тренировок и сильной командой тренеров.</p>
                </div>
                <div>
                    <p class="text-sm font-semibold">Навигация</p>
                    <ul class="mt-2 space-y-1 text-xs text-slate-300">
                        <li><a href="#about" class="inline-flex items-center gap-2"><x-icon name="chevron-right" class="h-6 w-6 text-orange-400" />О нас</a></li>
                        <li><a href="#products" class="inline-flex items-center gap-2"><x-icon name="chevron-right" class="h-6 w-6 text-orange-400" />Абонементы</a></li>
                        <li><a href="#reviews" class="inline-flex items-center gap-2"><x-icon name="chevron-right" class="h-6 w-6 text-orange-400" />Отзывы</a></li>
                    </ul>
                </div>
                <div>
                    <p class="text-sm font-semibold">Направления</p>
                    <ul class="mt-2 space-y-1 text-xs text-slate-300">
                        <li class="inline-flex items-center gap-2"><x-icon name="chevron-right" class="h-6 w-6 text-orange-400" />Тренажерный зал</li>
                        <li class="inline-flex items-center gap-2"><x-icon name="chevron-right" class="h-6 w-6 text-orange-400" />Кардио и выносливость</li>
                        <li class="inline-flex items-center gap-2"><x-icon name="chevron-right" class="h-6 w-6 text-orange-400" />Йога и мобильность</li>
                    </ul>
                </div>
                <div>
                    <p class="text-sm font-semibold">Контакты</p>
                    <ul class="mt-2 space-y-1 text-xs text-slate-300">
                        @foreach($contacts as $contact)
                            <li class="inline-flex items-center gap-2">
                                <x-icon name="chevron-right" class="h-6 w-6 text-orange-400" />
                                {{ $contact->value }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <div class="mx-auto w-full max-w-6xl border-t border-white/10 px-4 py-4 text-center text-xs text-slate-400">
                © {{ date('Y') }} IronCore Fitness. Все права защищены.
            </div>
        </footer>
    </div>
</x-layouts.app>
