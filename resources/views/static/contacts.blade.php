@extends('layouts.app')
@section('title', 'Контакты — '.config('app.name'))
@section('description', 'Контакты музыкального сайта '.config('app.name').' Обратная связь, правообладателям, сотрудничество.')

@section('content')
    <main class="info-main">
        <div class="info-card">

            <div class="info-card-banner" style="background:linear-gradient(90deg,#0ea5e9,#2563eb,#7c3aed)"></div>

            <div class="info-card-head">
                <div class="info-head-icon" style="background:#eff6ff; border-color:#bfdbfe">
                    <i class="ti ti-mail" style="color:#2563eb"></i>
                </div>
                <div class="info-head-text">
                    <h1>Контакты</h1>
                    <p>Все способы связаться с командой mp3.bar</p>
                </div>
            </div>

            <div class="info-body">

                <h2><span class="sec-num"><i class="ti ti-address-book"></i></span>Способы связи</h2>

                <div class="contact-grid">
                    <div class="contact-card">
                        <div class="contact-card-icon" style="background:#eff6ff; color:#2563eb">
                            <i class="ti ti-mail"></i>
                        </div>
                        <div class="contact-card-label">Общие вопросы</div>
                        <a class="contact-card-val" href="mailto:info@mp3.baru">info@mp3.bar</a>
                        <div class="contact-card-note">Ответ в течение 24 ч</div>
                    </div>
                    <div class="contact-card">
                        <div class="contact-card-icon" style="background:#f0fdf4; color:#16a34a">
                            <i class="ti ti-tool"></i>
                        </div>
                        <div class="contact-card-label">Техподдержка</div>
                        <a class="contact-card-val" href="mailto:support@mp3.bar">support@mp3.bar</a>
                        <div class="contact-card-note">Пн–Пт, 10:00–19:00</div>
                    </div>
                    <div class="contact-card">
                        <div class="contact-card-icon" style="background:#fff7ed; color:#ea580c">
                            <i class="ti ti-shield-check"></i>
                        </div>
                        <div class="contact-card-label">Правообладателям</div>
                        <a class="contact-card-val" href="mailto:dmca@mp3.bar">dmca@mp3.bar</a>
                        <div class="contact-card-note">Ответ в течение 72 ч</div>
                    </div>
                    <div class="contact-card">
                        <div class="contact-card-icon" style="background:#faf5ff; color:#7c3aed">
                            <i class="ti ti-handshake"></i>
                        </div>
                        <div class="contact-card-label">Партнёрство и реклама</div>
                        <a class="contact-card-val" href="mailto:ads@mp3.bar">ads@mp3.bar</a>
                        <div class="contact-card-note">Предложения о сотрудничестве</div>
                    </div>
                </div>

                <hr class="info-hr"/>

                <h2><span class="sec-num"><i class="ti ti-send"></i></span>Быстрое сообщение</h2>
                <p>Или напишите нам прямо здесь — это быстрее:</p>

                <form class="info-form" action="{{ route('web.contactSend') }}" method="post">

                    <div class="form-grid">
                        <div class="form-row">
                            <label class="form-label">Имя <span class="req">*</span></label>
                            <input class="form-control" type="text" name="name" required placeholder="Ваше имя"/>
                        </div>
                        <div class="form-row">
                            <label class="form-label">Email <span class="req">*</span></label>
                            <input class="form-control" type="email" name="email" required placeholder="your@email.com"/>
                        </div>
                    </div>

                    <div class="form-row">
                        <label class="form-label">Тема</label>
                        <select class="form-control" name="subject">
                            <option value="">— Выберите тему —</option>
                            <option>Технический вопрос</option>
                            <option>Работа сайта</option>
                            <option>Предложение по улучшению</option>
                            <option>Сотрудничество</option>
                            <option>Другое</option>
                        </select>
                    </div>

                    <div class="form-row">
                        <label class="form-label">Сообщение <span class="req">*</span></label>
                        <textarea class="form-control" name="msg" rows="5" placeholder="Ваш вопрос или сообщение…"></textarea>
                    </div>

                    <div class="form-footer">
                        <button class="btn-send btn-send--blue" type="submit">
                            <i class="ti ti-send"></i>
                            Отправить
                        </button>
                        <span class="form-required-note">* — обязательные поля</span>
                    </div>
                </form>

                <div class="info-box info-box--orange" style="margin-top:20px">
                    <i class="ti ti-alert-triangle"></i>
                    <div>
                        <strong>Жалобы на контент и DMCA:</strong> для удаления треков по запросу правообладателей — используйте страницу <a href="{{ route('web.dmca') }}">«Правообладателям»</a> с заполнением специальной формы.
                    </div>
                </div>

            </div>
        </div>
    </main>
@endsection
