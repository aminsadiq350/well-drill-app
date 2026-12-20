# Well Drill App

A web application for well drilling data. Upload a well log spreadsheet, see rock composition charted by depth, and ask questions about the selected well through an AI chatbot.

Built by Amin Sadiq in October 2025 as a take-home exercise, with Google Jules as an AI coding assistant.

**Demo video (5 minutes):** [Watch on Loom](https://www.loom.com/share/1aae3177bf9d4bbb918f68575b066406)

## Features

- Upload well logs as `.xlsx`, `.xls` or `.csv`. Rows are read in chunks of 1,000 and inserted in batches, inside a database transaction that rolls back if the import fails.
- Charts for rock composition, DT and GR for each well, drawn with Chart.js.
- A chatbot that receives a summary of the selected well with each question: number of depth records, depth range and average GR.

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
      +--> Bytez API   chat model, called with the well summary and the question
```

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

The tests cover spreadsheet upload, the import mapping and the well endpoints.

## Limitations

- The chatbot sees summary figures only, so it cannot answer questions about a specific depth.
- The API has no authentication. Add it before deploying anywhere public.
- There is no automated deployment. [CICD_GUIDE.md](CICD_GUIDE.md) describes a GitHub Actions workflow that could be added.

## Contact

[github.com/aminsadiq350](https://github.com/aminsadiq350) | [s.amin@prodigitaldesigns.com](mailto:s.amin@prodigitaldesigns.com)
