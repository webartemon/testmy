@extends('layouts.app')
@section('title', 'Правообладателям | '.config('app.name'))
@section('description', 'Правообладателям | '.config('app.name'))

@section('content')
    <main class="info-main">
        <div class="info-card">

            <div class="info-card-banner" style="background:linear-gradient(90deg,#b45309,#ea580c,#f59e0b)"></div>

            <div class="info-card-head">
                <div class="info-head-icon" style="background:#fff7ed; border-color:#fed7aa">
                    <i class="ti ti-shield-check" style="color:#ea580c"></i>
                </div>
                <div class="info-head-text">
                    <h1>Правообладателям</h1>
                    <p>Информация для владельцев авторских прав, лейблов, издательств и их представителей.</p>
                    <div class="info-meta">
                        <span><i class="ti ti-clock"></i> Обработка запросов: до 72 часов</span>
                        <span><i class="ti ti-mail"></i> dmca@mp3.bar</span>
                    </div>
                </div>
            </div>

            <div class="info-body">

                <div class="info-box info-box--blue">
                    <i class="ti ti-info-circle"></i>
                    <div>
                        <strong>Наша позиция:</strong> мы уважаем права интеллектуальной собственности и оперативно
                        реагируем на обоснованные запросы об удалении контента. Если вы являетесь правообладателем или
                        действуете от его имени — заполните форму ниже.
                    </div>
                </div>

                <!-- 1 -->
                <h2><span class="sec-num">1</span>Наша политика в отношении авторских прав</h2>
                <p>MP3.bar — информационный агрегатор, предоставляющий доступ к музыкальному контенту исключительно для
                    личного некоммерческого прослушивания и скачивания пользователями. Мы не являемся правообладателями
                    размещённого контента.</p>
                <p>Мы соблюдаем требования:</p>
                <ul>
                    <li>Часть IV Гражданского кодекса РФ об интеллектуальной собственности</li>
                    <li>Digital Millennium Copyright Act (DMCA) — для правообладателей из США</li>
                    <li>Директивы ЕС об авторском праве на едином цифровом рынке</li>
                </ul>
                <p>При получении обоснованного запроса мы удаляем указанный контент в течение <strong>72 рабочих
                        часов</strong>.</p>

                <!-- 2 -->
                <h2><span class="sec-num">2</span>Как подать запрос на удаление</h2>

                <div class="info-box info-box--orange">
                    <i class="ti ti-alert-triangle"></i>
                    <div>
                        <strong>Важно:</strong> отправляйте запросы только если вы действительно являетесь
                        правообладателем или официальным представителем. Ложные заявления могут повлечь юридическую
                        ответственность.
                    </div>
                </div>

                <p>Для удаления контента необходимо предоставить следующую информацию:</p>
                <ul>
                    <li>Ваше полное имя и контактные данные (email, телефон)</li>
                    <li>Название организации / лейбла (если применимо)</li>
                    <li>Точные ссылки на страницы с контентом, подлежащим удалению</li>
                    <li>Описание охраняемого произведения (название, исполнитель, год)</li>
                    <li>Подтверждение того, что вы являетесь правообладателем или его уполномоченным представителем</li>
                    <li>Заявление о добросовестности уведомления</li>
                </ul>

                <!-- 3 -->
                <h2><span class="sec-num">3</span>Форма запроса на удаление</h2>

                <form class="info-form" action="{{ route('web.dmcaSend') }}" method="post">

                    <div class="form-row">
                        <label class="form-label">Тип заявителя <span class="req">*</span></label>
                        <select class="form-control" name="subj">
                            <option value="">— Выберите —</option>
                            <option>Правообладатель (физическое лицо)</option>
                            <option>Музыкальный лейбл / издательство</option>
                            <option>Уполномоченный представитель (агент)</option>
                            <option>Collecting society (РАО, ВОИС и др.)</option>
                        </select>
                    </div>

                    <div class="form-grid">
                        <div class="form-row">
                            <label class="form-label">Имя / Организация <span class="req">*</span></label>
                            <input class="form-control" type="text" name="name"
                                   placeholder="Ваше имя или название компании"/>
                        </div>
                        <div class="form-row">
                            <label class="form-label">Email <span class="req">*</span></label>
                            <input class="form-control" type="email" name="email" placeholder="legal@yourcompany.com"/>
                        </div>
                    </div>

                    <div class="form-row">
                        <label class="form-label">Ссылки на контент для удаления <span class="req">*</span></label>
                        <textarea class="form-control" name="msg" rows="5"
                                  placeholder="https://mp3.bar/track/name-1&#10;https://mp3.bar/track/name-2&#10;(по одной ссылке на строку)"></textarea>
                        <div class="form-hint">Укажите прямые ссылки на страницы треков. Каждая ссылка — с новой
                            строки.
                        </div>
                    </div>

                    <div class="form-row">
                        <label class="form-label">Описание охраняемого произведения <span class="req">*</span></label>
                        <textarea class="form-control" name="desc" rows="3"
                                  placeholder="Например: «Broken Strings», исполнитель James Morrison, © 2008 Polydor Records"></textarea>
                    </div>

                    <div class="form-footer">
                        <button class="btn-send btn-send--orange" type="submit">
                            <i class="ti ti-send"></i>
                            Отправить запрос на удаление
                        </button>
                        <span class="form-required-note">* — обязательные поля</span>
                    </div>
                </form>

                <hr class="info-hr"/>

                <!-- 4 -->
                <h2><span class="sec-num">4</span>Альтернативные способы подачи</h2>

                <table class="info-table">
                    <thead>
                    <tr>
                        <th>Способ</th>
                        <th>Куда обращаться</th>
                        <th>Срок ответа</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td><strong>Email</strong></td>
                        <td><a href="mailto:support@mp3.bar">support@mp3.bar</a></td>
                        <td>До 72 часов</td>
                    </tr>
                    <tr>
                        <td><strong>DMCA Agent</strong></td>
                        <td><a href="mailto:dmca@mp3.bar">dmca@mp3.bar</a></td>
                        <td>До 72 часов</td>
                    </tr>
                    </tbody>
                </table>

                <!-- 5 -->
                <h2><span class="sec-num">5</span>Сотрудничество с правообладателями</h2>
                <p>Мы открыты к официальному сотрудничеству с лейблами, издательствами и агрегаторами. Если вы
                    заинтересованы в партнёрстве или лицензировании контента — свяжитесь с нами: <a
                            href="mailto:ads@mp3.bar">ads@mp3.bar</a></p>


            </div>
        </div>
    </main>
@endsection
