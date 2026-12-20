import json
import urllib.error
import urllib.request

BASE = "http://127.0.0.1:8080/api"


def req(method, path, data=None, token=None):
    headers = {"Accept": "application/json"}
    if token:
        headers["Authorization"] = f"Bearer {token}"

    body = None
    if data is not None:
        body = json.dumps(data).encode("utf-8")
        headers["Content-Type"] = "application/json"

    request = urllib.request.Request(f"{BASE}{path}", data=body, headers=headers, method=method)
    try:
        with urllib.request.urlopen(request) as resp:
            raw = resp.read().decode("utf-8")
            return resp.status, json.loads(raw) if raw else None
    except urllib.error.HTTPError as e:
        raw = e.read().decode("utf-8")
        try:
            payload = json.loads(raw)
        except Exception:
            payload = raw
        return e.code, payload


# 1. Список статей (пагинация)
status, body = req("GET", "/articles")
print("GET /articles ->", status, "total:", body.get("total") if isinstance(body, dict) else body)

# 2. Регистрация или логин
email = "lab15_test@example.com"
password = "password123"
status, reg = req(
    "POST",
    "/register",
    {
        "name": "Lab15User",
        "email": email,
        "password": password,
        "password_confirmation": password,
    },
)
print("POST /register ->", status, reg)

token = reg.get("token") if isinstance(reg, dict) else None
if not token:
    status, login = req("POST", "/login", {"email": email, "password": password})
    print("POST /login ->", status, login)
    token = login.get("token") if isinstance(login, dict) else None

# 3. Защищённые эндпоинты + CRUD
if token:
    status, user = req("GET", "/user", token=token)
    print("GET /user ->", status, user)

    status, created = req(
        "POST",
        "/articles",
        {
            "name": "Тестовая статья Lab 15",
            "shortDesc": "Короткое описание",
            "desc": "Достаточно длинное описание статьи для прохождения валидации.",
            "date": "2026-12-20",
        },
        token=token,
    )
    print("POST /articles ->", status, created)

    article_id = None
    if isinstance(created, dict):
        article_id = (created.get("article") or created.get("data") or {}).get("id")

    if article_id:
        print("GET /articles/{id} ->", req("GET", f"/articles/{article_id}", token=token)[0])
        print(
            "PUT /articles/{id} ->",
            req(
                "PUT",
                f"/articles/{article_id}",
                {
                    "name": "Обновлённая статья Lab 15",
                    "shortDesc": "Новое описание",
                    "desc": "Обновлённое описание статьи с длиной больше десяти символов.",
                    "date": "2026-12-20",
                },
                token=token,
            )[0],
        )
        print("DELETE /articles/{id} ->", req("DELETE", f"/articles/{article_id}", token=token)[0])

    status, logout = req("POST", "/logout", token=token)
    print("POST /logout ->", status, logout)