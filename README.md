# Stock list

A small stock list that shows create, read, update and delete with plain PHP, MySQL and JavaScript. Nothing to build.

## Run it

You need PHP 8.1 or newer with the `mysqli` extension, and MySQL or MariaDB.

```bash
git clone https://github.com/mzain2004/CRUD-App-PHP.git
cd CRUD-App-PHP
mysql -u root -p < schema.sql
php -S localhost:8000
```

Open <http://localhost:8000/index.html>.

The app connects to `localhost` as `root` with no password, which suits a local XAMPP install. Set `DB_HOST`, `DB_USER`, `DB_PASS` and `DB_NAME` to change that.

There is no login, so anyone who can open the page can change the list. Keep it on your own machine or put a login in front of it.

## API

| Action | Request | Body |
| --- | --- | --- |
| Create | `POST backend.php?action=create` | `name=Keyboard` |
| Read | `GET backend.php?action=read` | |
| Update | `POST backend.php?action=update` | `id=1&name=Mouse` |
| Delete | `POST backend.php?action=delete` | `id=1` |

Every response is JSON. A failure has a matching HTTP status and an `error` message.

## How it's built

| File | Job |
| --- | --- |
| `backend.php` | Picks the action and sends the response |
| `src/http.php` | Checks requests and writes JSON |
| `src/ItemRepository.php` | The database connection and every query |
| `app.js` | Draws the list and sends changes |
| `fonts/` | Barlow Condensed, under the SIL Open Font License |

## License

[MIT](LICENSE)
