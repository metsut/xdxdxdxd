from docx import Document
from docx.shared import Pt, Cm
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.oxml import OxmlElement
from docx.oxml.ns import qn

TITLE = "Разработка интернет-магазина цифровых товаров"
STUDENT = "Капков Александр Романович"
GROUP = "ДИС-242.1/21"
SPECIALTY = "09.02.07 Информационные системы и программирование"
PM = "ПМ.09 Проектирование, разработка и оптимизация веб-приложений"
CITY = "Ижевск"
YEAR = "2026"


def set_margins(section):
    section.top_margin = Cm(2)
    section.bottom_margin = Cm(2)
    section.left_margin = Cm(2)
    section.right_margin = Cm(1)


def set_default_style(doc: Document):
    style = doc.styles["Normal"]
    style.font.name = "Times New Roman"
    style._element.rPr.rFonts.set(qn("w:eastAsia"), "Times New Roman")
    style.font.size = Pt(14)
    pformat = style.paragraph_format
    pformat.line_spacing = 1.5
    pformat.space_before = Pt(0)
    pformat.space_after = Pt(0)
    pformat.first_line_indent = Cm(1.25)


def add_center(doc: Document, text: str, bold: bool = False, size: int = 14, spacing_after: int = 0):
    p = doc.add_paragraph()
    p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    run = p.add_run(text)
    run.bold = bold
    run.font.size = Pt(size)
    p.paragraph_format.space_after = Pt(spacing_after)
    p.paragraph_format.first_line_indent = Cm(0)
    return p


def add_title_page(doc: Document):
    add_center(doc, "Цикловая комиссия")
    add_center(doc, "Информационные системы и программирование")
    doc.add_paragraph().paragraph_format.first_line_indent = Cm(0)

    p = doc.add_paragraph(f"Специальность {SPECIALTY}")
    p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p.paragraph_format.first_line_indent = Cm(0)

    p = doc.add_paragraph(f"Группа {GROUP}")
    p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p.paragraph_format.first_line_indent = Cm(0)

    doc.add_paragraph().paragraph_format.first_line_indent = Cm(0)

    add_center(doc, "КУРСОВАЯ РАБОТА", bold=True, size=16, spacing_after=6)
    add_center(doc, f"по {PM}", spacing_after=6)
    add_center(doc, f"на тему {TITLE}", bold=True, spacing_after=12)

    p = doc.add_paragraph()
    p.paragraph_format.first_line_indent = Cm(0)
    p.add_run(f"Студент: {STUDENT}")

    p = doc.add_paragraph()
    p.paragraph_format.first_line_indent = Cm(0)
    p.add_run("Руководитель: ______________________________")

    doc.add_paragraph().paragraph_format.first_line_indent = Cm(0)

    p = doc.add_paragraph("Работа допущена к защите")
    p.paragraph_format.first_line_indent = Cm(0)

    p = doc.add_paragraph("«____» ______________ 20___ г.")
    p.paragraph_format.first_line_indent = Cm(0)

    p = doc.add_paragraph("Оценка ________________     Подпись ________________")
    p.paragraph_format.first_line_indent = Cm(0)

    doc.add_paragraph().paragraph_format.first_line_indent = Cm(0)
    add_center(doc, f"{CITY}, {YEAR}")


def add_heading(doc: Document, text: str, level: int = 1):
    p = doc.add_paragraph()
    p.paragraph_format.first_line_indent = Cm(0)
    p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    run = p.add_run(text)
    run.bold = True
    run.font.size = Pt(16 if level == 1 else 14)
    return p


def add_toc_placeholder(doc: Document):
    add_heading(doc, "СОДЕРЖАНИЕ", level=1)
    p = doc.add_paragraph("(Оглавление формируется автоматически в Word: Ссылки → Оглавление)")
    p.paragraph_format.first_line_indent = Cm(0)
    p.runs[0].italic = True


def add_page_numbers(doc: Document):
    section = doc.sections[0]
    footer = section.footer
    p = footer.paragraphs[0]
    p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    run = p.add_run()

    fld_char_begin = OxmlElement("w:fldChar")
    fld_char_begin.set(qn("w:fldCharType"), "begin")

    instr_text = OxmlElement("w:instrText")
    instr_text.set(qn("xml:space"), "preserve")
    instr_text.text = " PAGE "

    fld_char_end = OxmlElement("w:fldChar")
    fld_char_end.set(qn("w:fldCharType"), "end")

    run._r.append(fld_char_begin)
    run._r.append(instr_text)
    run._r.append(fld_char_end)


def add_body(doc: Document):
    add_heading(doc, "ВВЕДЕНИЕ", level=1)
    doc.add_paragraph(
        "Современный рынок программных продуктов и цифрового контента активно развивается: пользователи покупают приложения, "
        "подписки, электронные книги, шаблоны, графические материалы и другие цифровые товары через интернет. "
        "Для продавца важны удобный каталог, простое оформление покупки, учет заказов и возможность сопровождения клиента после оплаты. "
        "В этих условиях интернет-магазин цифровых товаров является практической информационной системой, сочетающей "
        "проектирование интерфейсов, серверную разработку, моделирование данных и обеспечение безопасности.\n\n"
        "Тема курсовой работы — разработка интернет-магазина цифровых товаров. В качестве технологической основы выбран "
        "фреймворк Laravel (версия 8), который предоставляет готовую MVC-архитектуру, маршрутизацию, шаблонизацию Blade и ORM Eloquent. "
        "Интернет-магазин является примером прикладного веб-приложения: требуется реализовать каталог товаров, регистрацию и авторизацию "
        "пользователей, оформление заказов, страницу оплаты (в учебном варианте — имитация) и административный раздел.\n\n"
        "Объектом исследования является веб-приложение интернет-магазина как информационная система электронной коммерции. "
        "Предмет исследования — методы проектирования и разработки веб-приложения для продажи цифровых товаров с использованием Laravel.\n\n"
        "Цель работы — спроектировать и реализовать веб-приложение интернет-магазина цифровых товаров, обеспечивающее просмотр каталога, "
        "покупку товара, фиксацию заказа и доступ пользователя к истории заказов.\n\n"
        "Для достижения цели решаются следующие задачи: изучить теоретические основы построения интернет-магазинов; определить требования "
        "к структуре и функциональности системы; обосновать выбор технологического стека; спроектировать маршруты и модель данных; "
        "реализовать пользовательский интерфейс и основные сценарии; описать тестирование и направления дальнейшего развития."
    )

    add_heading(doc, "1 ТЕОРЕТИЧЕСКИЕ ОСНОВЫ ПРОЕКТИРОВАНИЯ И РАЗРАБОТКИ ИНТЕРНЕТ-МАГАЗИНА", level=1)

    add_heading(doc, "1.1 Интернет-магазин цифровых товаров как объект проектирования", level=2)
    doc.add_paragraph(
        "Интернет-магазин цифровых товаров — это веб-приложение, предназначенное для продажи нематериальных продуктов, "
        "которые доставляются покупателю в электронной форме (например, ссылкой на скачивание, доступом в личном кабинете или кодом). "
        "В отличие от магазина физических товаров, в такой системе отсутствуют процессы складского учета и доставки, однако возрастает "
        "значимость учета прав доступа, фиксирования факта покупки и сопровождения клиента после оплаты."
    )

    add_heading(doc, "1.2 Анализ технологий и обоснование выбора Laravel", level=2)
    doc.add_paragraph(
        "Для разработки интернет-магазина могут применяться различные технологии: серверные фреймворки (Laravel, Django, Express), "
        "CMS-системы или SPA-приложения с отдельным backend. Laravel удобен для учебного проекта, так как предоставляет встроенные механизмы "
        "маршрутизации, работы с шаблонами (Blade), миграций, валидации и аутентификации. Использование MVC-архитектуры облегчает "
        "сопровождение, а ORM Eloquent упрощает работу с реляционной базой данных."
    )

    add_heading(doc, "1.3 Требования к интерфейсу и безопасности", level=2)
    doc.add_paragraph(
        "Пользовательский интерфейс магазина должен быть понятным и предсказуемым: каталог — в виде карточек, страница товара — с описанием "
        "и ценой, оформление — с минимальным количеством шагов. Для приложения, работающего с учетными записями и заказами, важна безопасность: "
        "CSRF-защита форм, хеширование паролей, разграничение доступа к заказам, валидация входных данных. Laravel предоставляет для этого "
        "стандартные средства."
    )

    add_heading(doc, "2 ПРОЕКТИРОВАНИЕ И РЕАЛИЗАЦИЯ ИНТЕРНЕТ-МАГАЗИНА ЦИФРОВЫХ ТОВАРОВ", level=1)

    add_heading(doc, "2.1 Назначение и общая характеристика проекта", level=2)
    doc.add_paragraph(
        "Разработанное веб-приложение представляет собой интернет-магазин цифровых товаров с каталогом, карточками товаров, авторизацией, "
        "личным кабинетом, оформлением заказа и имитацией оплаты. Реализована административная часть, доступная пользователям с ролью "
        "администратора, где можно управлять товарами и просматривать заказы. Интерфейс выполнен в едином темном стиле."
    )

    add_heading(doc, "2.2 Маршруты и серверная логика", level=2)
    doc.add_paragraph(
        "Маршруты приложения определены в файле routes/web.php. Публичная часть включает главную страницу с каталогом, страницу товара и контакты. "
        "Для пользователей предусмотрены вход, регистрация и личный кабинет. Оформление заказа и оплата доступны только авторизованным пользователям. "
        "Оплата реализована в виде учебной имитации, после чего заказ получает соответствующий статус."
    )

    add_heading(doc, "2.3 Модель данных (товары и заказы)", level=2)
    doc.add_paragraph(
        "В базе данных выделены сущности: Product (товар), Order (заказ), OrderItem (позиция заказа) и User (пользователь). "
        "Товар содержит название, описание, цену, скидку и изображение. Заказ связан с пользователем и хранит статус и контактные данные. "
        "Позиции заказа связывают заказ с конкретными товарами, фиксируя цену и количество."
    )

    add_heading(doc, "2.4 Пользовательский интерфейс", level=2)
    doc.add_paragraph(
        "Интерфейс реализован на Blade-шаблонах (resources/views). Общий макет layouts/app.blade.php задает шапку навигации, область сообщений "
        "и подвал сайта. Страница каталога выводит карточки товаров, страница товара — подробное описание и кнопку покупки. "
        "В личном кабинете отображается история заказов пользователя. Административный интерфейс использует отдельный макет layouts/admin.blade.php."
    )

    add_heading(doc, "2.5 Тестирование и перспективы развития", level=2)
    doc.add_paragraph(
        "Проверка работоспособности выполнялась путем прохождения основных сценариев: просмотр каталога, регистрация и вход, оформление заказа, "
        "успешная/неуспешная оплата, просмотр истории заказов, работа админ-панели. В дальнейшем проект может быть расширен: подключение реальной оплаты, "
        "улучшение поиска и фильтрации товаров, автоматическая выдача цифрового товара, расширение административной части и внедрение уведомлений."
    )

    add_heading(doc, "ЗАКЛЮЧЕНИЕ", level=1)
    doc.add_paragraph(
        "В ходе выполнения курсовой работы была достигнута цель — спроектировано и реализовано веб-приложение интернет-магазина цифровых товаров на Laravel. "
        "Рассмотрены теоретические аспекты построения интернет-магазинов, обоснован выбор технологического стека, спроектированы основные маршруты и модель "
        "данных, реализованы ключевые пользовательские сценарии и административный раздел. Полученный результат является работоспособным прототипом и может "
        "быть использован как основа для дальнейшего развития."
    )

    add_heading(doc, "СПИСОК ИСПОЛЬЗОВАННЫХ ИСТОЧНИКОВ", level=1)
    sources = [
        "Laravel Documentation. URL: https://laravel.com/docs (дата обращения: 28.04.2026).",
        "PHP Documentation. URL: https://www.php.net/docs.php (дата обращения: 28.04.2026).",
        "Bootstrap Documentation. URL: https://getbootstrap.com/docs/ (дата обращения: 28.04.2026).",
        "MySQL Documentation. URL: https://dev.mysql.com/doc/ (дата обращения: 28.04.2026).",
        "MDN Web Docs. URL: https://developer.mozilla.org/ (дата обращения: 28.04.2026).",
    ]
    for i, s in enumerate(sources, 1):
        p = doc.add_paragraph(f"{i}. {s}")
        p.paragraph_format.first_line_indent = Cm(0)

    add_heading(doc, "ПРИЛОЖЕНИЕ А. ОСНОВНЫЕ МАРШРУТЫ ПРИЛОЖЕНИЯ", level=1)
    routes = [
        "GET / — главная страница (каталог).",
        "GET /product/{id} — карточка товара.",
        "GET /contact — форма связи.",
        "POST /contact — отправка сообщения.",
        "GET /login — вход.",
        "POST /login — авторизация.",
        "GET /register — регистрация.",
        "POST /register — создание аккаунта.",
        "POST /logout — выход.",
        "GET /cabinet — личный кабинет (auth).",
        "GET /checkout/{product} — оформление заказа (auth).",
        "POST /orders — создание заказа (auth).",
        "GET /payment/{order} — страница оплаты (auth).",
        "POST /payment/{order}/success — успешная оплата (auth).",
        "POST /payment/{order}/fail — неуспешная оплата (auth).",
        "admin/* — раздел администратора (auth+admin).",
    ]
    for r in routes:
        p = doc.add_paragraph(r)
        p.paragraph_format.first_line_indent = Cm(0)

    add_heading(doc, "ПРИЛОЖЕНИЕ Б. СТРУКТУРА БАЗЫ ДАННЫХ (КРАТКО)", level=1)
    db = [
        "products(id, name, description, price, discount_percent, stock, image, created_at, updated_at)",
        "orders(id, user_id, status, address, email, phone, full_name, notes, created_at, updated_at)",
        "order_items(id, order_id, product_id, quantity, price, created_at, updated_at)",
        "users(id, name, email, password, is_admin, created_at, updated_at)",
    ]
    for t in db:
        p = doc.add_paragraph(t)
        p.paragraph_format.first_line_indent = Cm(0)


def main():
    doc = Document()
    set_default_style(doc)
    set_margins(doc.sections[0])

    add_title_page(doc)
    doc.add_page_break()
    add_toc_placeholder(doc)
    doc.add_page_break()
    add_body(doc)
    add_page_numbers(doc)

    out = f"Курсовая_Капков_Александр_Романович_{YEAR}.docx"
    doc.save(out)
    print(out)


if __name__ == "__main__":
    main()

