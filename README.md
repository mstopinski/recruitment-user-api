# Users API

REST API (JSON) do zarządzania użytkownikami z wieloma adresami email oraz wysyłką powitalnych wiadomości.


## Sprawdzanie wysłanych maili

Maile trafiają do logów (`MAIL_MAILER=log`):

src/storage/logs/laravel.log


## Uruchomienie

```bash
docker compose up --build
```

Aplikacja automatycznie:
1. Zainstaluje zależności PHP (Composer)
2. Poczeka na gotowość PostgreSQL
3. Uruchomi migracje
4. Wystartuje serwer na `http://localhost:8000`

Worker (kolejka) startuje automatycznie po gotowości aplikacji.

### Seedowanie bazy testowymi danymi

```bash
docker compose exec app php artisan db:seed
```

| ID | Imię i nazwisko    | Telefon        | Emaile                                                       |
|----|--------------------|----------------|---------------------------------------------------------------|
| 1  | Jan Kowalski       | +48123456789   | jan@example.com, kowalski@example.com                         |
| 2  | Anna Nowak         | +48987654321   | anna@example.com, nowak@example.com, anna.nowak@example.com   |
| 3  | Piotr Wiśniewski   | +48111222333   | piotr@example.com                                             |

## Endpointy API

Base URL: `http://localhost:8000/api`

### Users CRUD

| Metoda   | Endpoint                              | Opis                           |
|----------|---------------------------------------|--------------------------------|
| `GET`    | `/api/users?page=1`                   | Lista użytkowników (paginacja) |
| `POST`   | `/api/users`                          | Utworzenie użytkownika          |
| `GET`    | `/api/users/{id}`                     | Szczegóły użytkownika          |
| `PATCH`  | `/api/users/{id}`                     | Aktualizacja (partial update)  |
| `DELETE` | `/api/users/{id}`                     | Usunięcie użytkownika          |

### User Emails

| Metoda   | Endpoint                              | Opis                        |
|----------|---------------------------------------|-----------------------------|
| `GET`    | `/api/users/{id}/emails`              | Lista emaili użytkownika    |
| `POST`   | `/api/users/{id}/emails`              | Dodanie emaila              |
| `DELETE` | `/api/users/{id}/emails/{emailId}`    | Usunięcie emaila            |

### Welcome Email

| Metoda   | Endpoint                              | Opis                             |
|----------|---------------------------------------|----------------------------------|
| `POST`   | `/api/users/{id}/send-welcome-email`  | Wysyłka do jednego użytkownika   |
| `POST`   | `/api/users/send-bulk-welcome-email`  | Wysyłka masowa (po ID userów)    |

## Format odpowiedzi

Wszystkie odpowiedzi mają ujednolicony format JSON:

```json
{
  "success": true,
  "data": { ... },
  "message": "User created successfully."
}
```

Błędy walidacji (422):

```json
{
  "success": false,
  "data": null,
  "message": "Validation failed.",
  "errors": {
    "phone_number": ["This phone number is already registered."],
    "emails.0": ["Each email must be a valid email address."]
  }
}
```

## Postman

Kolekcja Postmana z gotowymi requestami: [`postman_collection.json`](postman_collection.json)

## Walidacja

- **first_name, last_name** — wymagane, string, max 255
- **phone_number** — wymagany, format `+48123456789`, unikalny globalnie
- **emails** — wymagana tablica (min. 1), każdy email unikalny w ramach użytkownika
- **PATCH** — partial update (wszystkie pola opcjonalne z `sometimes`)

## Treść zadania:
Napisanie prostej aplikacji,  która ma za zadanie realizować
operacje CRUD 
użytkownika (użytkownik powinien mieć co najmniej takie dane jak,
imię , nazwisko, nr telefonu oraz wiele adresów e-mail
przypisanych do każdego użytkownika.

  dodatkowo aplikacja powinna mieć takie funkcje jak: 

- wysyłki przykładowego „maila" o treści „Witamy użytkownika
XXX (gdzie XXX jest nazwa użytkownika)" na wszystkie adresy danego
użytkownika

wymagania:
- Aplikacja z użyciem framework-a Laravel 12

Proszę napisać API, bez widoków realizujące zadanie z
użyciem  JSON, REST
