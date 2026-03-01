<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<title>AJAX Demo</title>

<style>
body {
    margin:0;
    font-family: Arial, sans-serif;
    background:#f1f3f6;
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
}

.card {
    background:white;
    width:600px;
    padding:30px;
    border-radius:15px;
    box-shadow:0 10px 30px rgba(0,0,0,0.1);
}

h2 {
    margin-top:0;
}

button {
    padding:10px 15px;
    border:none;
    border-radius:8px;
    background:#6366f1;
    color:white;
    cursor:pointer;
    margin-top:10px;
}

button:hover {
    background:#4f46e5;
}

input {
    width:100%;
    padding:10px;
    margin-top:10px;
    border-radius:8px;
    border:1px solid #ccc;
}

.item {
    margin-top:10px;
    padding:10px;
    background:#e5e7eb;
    border-radius:8px;
}

.message {
    margin-top:10px;
    font-weight:bold;
}
</style>
</head>
<body>

<div class="card">

<h2>Работа с AJAX (fetch)</h2>

<button onclick="loadData()">Обновить список</button>

<div id="list"></div>

<h3>Добавить новую запись</h3>

<input type="text" id="name" placeholder="Введите имя">
<button onclick="addData()">Добавить</button>

<div id="message" class="message"></div>

</div>

<script>

function loadData() {
    fetch("api.php")
        .then(res => res.json())
        .then(data => {
            let list = document.getElementById("list");
            list.innerHTML = "";

            data.items.forEach(item => {
                list.innerHTML += `<div class="item">${item.name}</div>`;
            });
        });
}

function addData() {

    let name = document.getElementById("name").value.trim();

    if(name === "") return;

    fetch("api.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({ name: name })
    })
    .then(res => res.json())
    .then(data => {
        document.getElementById("message").innerText = data.message;
        document.getElementById("name").value = "";
        loadData();
    });
}

window.onload = loadData;

</script>

</body>
</html>