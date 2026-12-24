# DevWebCamp

**Website for a tech event with talks, workshops and paid passes.** Attendees choose a pass, pay with PayPal and book their talks. The organizers run everything from an admin panel.

A practice project written in PHP without a framework, from the database to the screen.

> The interface is in Spanish.

![Home page](docs/img/home.webp)

*Screenshots use made-up test data.*

## The attendee

| Schedule | Speakers |
|---|---|
| ![Schedule](docs/img/schedule.webp) | ![Speakers](docs/img/speakers.webp) |

| Plans | Choosing talks and a gift | The pass |
|---|---|---|
| ![Plans](docs/img/plans.webp) | ![Choosing talks](docs/img/choose-events.webp) | ![Pass](docs/img/pass.webp) |

1. Creates an account and confirms it by email.
2. Chooses a free, virtual or in-person pass. Paid passes go through PayPal.
3. With an in-person pass, books up to five talks or workshops while there are seats left, and picks a gift.
4. Gets a pass with its own code and a link to share it.

## The organizer

![Admin dashboard](docs/img/admin-dashboard.webp)

| Talks and workshops | Editing an event |
|---|---|
| ![Events](docs/img/admin-events.webp) | ![Editing an event](docs/img/admin-edit-event.webp) |

| Speakers | Gifts chosen |
|---|---|
| ![Speakers](docs/img/admin-speakers.webp) | ![Gifts](docs/img/admin-gifts.webp) |

- Sees the latest sign-ups, the income, and the events with the most and the fewest seats left.
- Manages speakers, with their photo and social networks, and events, with their day, time and seats.
- Checks who signed up and how many gifts of each kind are needed.

## Tech stack

- **Backend:** PHP 8, MySQL, PHPMailer, Intervention Image
- **Frontend:** JavaScript, SASS, Swiper, Chart.js, Leaflet, Gulp and webpack
- **Payments:** PayPal

## How it is built

- **MVC without a framework.** The router, the controllers and the data access with Active Record are part of the project.
- **Payments are checked on the server.** The browser only sends the order number. The server asks PayPal whether it was paid and how much, and the amount decides the pass. The same payment cannot be used twice.
- **No overbooking.** The database checks and takes the seat in a single step, so two people cannot get the last one. If any of the chosen talks is full, none is saved.

### How a payment is checked

```mermaid
sequenceDiagram
    actor A as Attendee
    participant B as Browser
    participant S as Server (PHP)
    participant P as PayPal
    participant D as MySQL

    A->>B: Pays for a pass
    B->>P: Charges the order
    P-->>B: Order number
    B->>S: Sends only the order number
    S->>P: Was it paid? How much?
    P-->>S: Status and amount
    alt Paid, and the amount matches a pass
        S->>D: Saves the pass
        S-->>B: Goes on to the next step
    else Anything else
        S-->>B: Rejected, no pass
    end
```

### Data model

```mermaid
erDiagram
    usuarios ||--o| registros : "signs up"
    paquetes ||--o{ registros : "type of pass"
    regalos |o--o{ registros : "chosen gift"
    registros ||--o{ eventos_registros : books
    eventos ||--o{ eventos_registros : "is booked in"
    ponentes ||--o{ eventos : gives
    categorias ||--o{ eventos : "talk or workshop"
    dias ||--o{ eventos : day
    horas ||--o{ eventos : time
```

A sign-up (`registros`) joins one attendee with their pass, their gift and the events they booked.

## Security

- Every query keeps the SQL and the user's data apart, which prevents SQL injection.
- Every admin page checks the role before doing anything, and sign-up only accepts the fields of its form.
- Passwords are stored hashed, and the links sent by email carry a random token that works only once.
- Everything typed by a user is escaped before being shown, and uploaded photos are checked by content.

## Run it locally

You need PHP 8.2 or later, Composer and MySQL 8. The compiled CSS and JavaScript are included, so Node.js is only needed to change them.

1. Install the dependencies:

   ```bash
   composer install
   ```

2. Create the database and load the sample data:

   ```bash
   mysql -u root -p --default-character-set=utf8mb4 -e "source database/schema.sql"
   mysql -u root -p --default-character-set=utf8mb4 -e "source database/seed.sql"
   ```

3. Copy `includes/.env.example` to `includes/.env` and fill in the database user and password. The rest is optional:
   - **Email:** only needed to create accounts and recover passwords. It can come from a test inbox such as Mailtrap.
   - **PayPal:** only needed to buy a pass. It comes from a sandbox app on developer.paypal.com.

4. Start the server and open http://localhost:3000:

   ```bash
   php -S localhost:3000 -t public
   ```

## Try it

The sample data includes these accounts, all with the password `demo1234`:

| Account | Role |
|---|---|
| `admin@example.com` | Administrator |
| `asistente@example.com` | Attendee without a pass |
| `valeria@example.com` | Attendee with an in-person pass, talks not chosen yet |
| `martina@example.com` | Attendee who already has everything |

1. Look around the home page, the plans and the schedule without logging in.
2. Log in as Valeria, choose up to five talks and a gift, and get the pass.
3. Log in as the attendee without a pass and get the free one.
4. Log in as the administrator to see the dashboard, and add or edit speakers and events.

To change the styles or scripts, run `npm install` and `npm run dev`, which rebuilds them on every change.

## Known limits

- The payment check was tested with a simulated PayPal, not yet with a real sandbox account.
- It has no automated tests yet.
