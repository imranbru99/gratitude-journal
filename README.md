# Thankline

Thankline is three things from a date, kept short on purpose.

![List of Gratitude Journal records in Thankline](docs/screenshots/list.svg)

![New Thanks form in Thankline](docs/screenshots/form.svg)

![Pocket view of Thankline](docs/screenshots/pocket.svg)

Thankline is the Gratitude Journal for a person in Montreal. The only working list in the admin is **Thanks**. Records live in `thanks_lines`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Thankline when they need date written down before the day moves on. Thankline is three things from a date, kept short on purpose. The city on the home page is Montreal because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Thanks, and add a row. Each row is one gratitude journal entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Thankline screens, not a shared mock. The list shows saved rows. The form shows a new thanks entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Date, One, Two, Three.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Date | `for_date` | date | free value |
| One | `one` | string | free value |
| Two | `two` | string | free value |
| Three | `three` | string | free value |

- **Date** (`for_date`) is the date a person fills when they are working in Thankline. On the Thanks screen it is not optional decoration. Example: 2026-12-02.
- **One** (`one`) is the string a person fills when they are working in Thankline. On the Thanks screen it is not optional decoration. Example: One 1.
- **Two** (`two`) is the string a person fills when they are working in Thankline. On the Thanks screen it is not optional decoration. Example: Two 1.
- **Three** (`three`) is the string a person fills when they are working in Thankline. On the Thanks screen it is not optional decoration. Example: Three 1.

## A worked week

| Date | One | Two | Three |
| --- | --- | --- | --- |
| 2026-12-02 | One 1 | Two 1 | Three 1 |
| 2026-12-03 | One 2 | Two 2 | Three 2 |
| 2026-12-04 | One 3 | Two 3 | Three 3 |

Read the first row as a real entry a person in Montreal would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Bring it up locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## The admin hour

1. Open `/admin` and sign in.
2. The dashboard counts how many thanks rows exist.
3. Open **Thanks**.
4. Create a row. Start with **Date**.
5. Fill One, Two, Three.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Thankline does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on gratitude journal.

## Road ahead

- Export the `thanks_lines` table when a person asks for their own copy.
- Remind Montreal users the day before a dated **One** falls due.
- Let two people share one Thankline login without overwriting each other's last edit.
- Add a quiet weekly email that lists open thanks rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

