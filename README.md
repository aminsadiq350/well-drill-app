# Well Drill App

A web application for well drilling data. Upload a well log spreadsheet, see rock composition charted by depth, and ask questions about the selected well through an AI chatbot.

Built by Amin Sadiq in October 2025 as a take-home exercise, with Google Jules as an AI coding assistant.

**Demo video (5 minutes):** [Watch on Loom](https://www.loom.com/share/1aae3177bf9d4bbb918f68575b066406)

## Features

- Upload well logs as `.xlsx`, `.xls` or `.csv`. Rows are read in chunks of 1,000 and inserted in batches, inside a database transaction that rolls back if the import fails.
- Charts for rock composition, DT and GR for each well, drawn with Chart.js.
- A chatbot that answers from the well's own readings. Ask about a depth ("what rock is at 2,000 ft?") or a range ("between 1,300 and 1,400 m") and the matching rows are sent to the model along with a summary of the well.

## Tech stack

| Layer | Technology |
| --- | --- |
| Backend | Laravel 12, Laravel Excel |
| Frontend | Vue 3, Tailwind CSS, Chart.js, Vite |
| Database | MySQL (in-memory SQLite for tests) |
| AI | Any chat model on [Bytez](https://bytez.com/models), set in `.env` |

## How it works

```plaintext
Vue 3 frontend
      |
      v
Laravel API
      |
      +--> MySQL       wells and their data points
      |
      +--> Bytez API   chat model, called with the relevant readings and the question
```

### How the chatbot finds data

`WellContextBuilder` picks the data before the model is called, so a question never sends more than 40 readings:

1. Every question gets a summary: depth range, DT and GR figures, and the average and peak of each rock type.
2. Depths in the question are found with pattern matching. Feet are converted to metres.
3. A single depth adds the closest reading. A range adds its averages and up to 40 evenly spaced readings.
4. A depth outside the well is reported to the model as missing, and the prompt tells it not to guess.

Rock shares, DT and GR are sent in the same units the charts show.

| Method | Endpoint | Purpose |
| --- | --- | --- |
| GET | `/api/wells` | List wells |
| GET | `/api/wells/{well}` | One well with its data points |
| POST | `/api/wells/upload` | Import a spreadsheet as a new well |
| POST | `/api/chat` | Ask the chatbot a question |

### Spreadsheet format

The first row must contain these headers. Rows without a depth are skipped, and other missing values are stored as 0.

```plaintext
DEPTH,%SH,%SS,%LS,%DOL,%ANH,%Coal,%Salt,DT,GR
```

## Setup

Requires PHP 8.3 or 8.4, Composer, Node.js and MySQL.

```bash
git clone https://github.com/aminsadiq350/well-drill-app.git
cd well-drill-app

composer install
npm install

cp .env.example .env
php artisan key:generate
```

Set the database connection in `.env`, then add a Bytez API key and the ID of the model to use:

```plaintext
BYTEZ_API_KEY=
BYTEZ_API_MODEL=
```

Then create the tables, build the frontend and start the server:

```bash
php artisan migrate
npm run build
php artisan serve
```

## Tests

```bash
php artisan test
```

The tests cover spreadsheet upload, the import mapping, the well endpoints, and the data the chatbot sends to the model. The Bytez API is faked.

## Limitations

- Each chat question stands alone. Earlier messages are not sent, so follow-ups such as "and 10 metres deeper?" do not work.
- Depths must be written as numbers. "Two thousand feet" is not recognised.
- The API has no authentication, so anyone who can reach it can read and upload wells. Uploads are limited to 10 MB and 10 a minute, and chat to 20 messages a minute. Add authentication and set `APP_DEBUG=false` before deploying anywhere public.
- There is no automated deployment. [CICD_GUIDE.md](CICD_GUIDE.md) describes a GitHub Actions workflow that could be added.

## Contact

[github.com/aminsadiq350](https://github.com/aminsadiq350) | [s.amin@prodigitaldesigns.com](mailto:s.amin@prodigitaldesigns.com)
