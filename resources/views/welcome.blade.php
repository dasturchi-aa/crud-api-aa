<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Bootstrap</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-gray-400">

    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4>CRUD App (Posts)</h4>
            </div>

            <div class="card-body">

                <div id="alertBox" class="alert d-none"></div>

                <div class="row mb-3">
                    <div class="col">
                        <input type="text" id="title" class="form-control" placeholder="Title">
                    </div>
                    <div class="col">
                        <input type="text" id="body" class="form-control" placeholder="Body">
                    </div>
                    <div class="col-auto">
                        <button class="btn btn-success" onclick="addPost()">Add</button>
                    </div>
                </div>

                <table class="table table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Body</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="posts"></tbody>
                </table>

            </div>
        </div>
    </div>

    <!-- view uchun modal oynna -->
    <div class="modal fade" id="viewModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5>Post Details</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p><b>ID:</b> <span id="viewId"></span></p>
                    <p><b>Title:</b> <span id="viewTitle"></span></p>
                    <p><b>Body:</b> <span id="viewBody"></span></p>
                </div>
            </div>
        </div>
    </div>

    <script>
        const API = "http://127.0.0.1:8000/api/posts";

        function showAlert(msg, type = "danger") {
            const box = document.getElementById("alertBox");
            box.textContent = msg;
            box.className = `alert alert-${type}`;
            setTimeout(() => box.className = "alert d-none", 3000);
        }

        // ekranga chiqarish
        function getPosts() {
            fetch(API)
                .then(res => res.json())
                .then(data => {
                    let rows = "";
                    data.forEach(p => {
                        rows += `
            <tr>
                <td>${p.id}</td>
                <td>${p.title}</td>
                <td>${p.body}</td>
                <td>
                    <button class="btn my-1  btn-info btn-sm" onclick="viewPost(${p.id})">View</button>
                    <button class="btn my-1  btn-warning btn-sm" onclick="editPost(${p.id}, '${escapeQuotes(p.title)}', '${escapeQuotes(p.body)}')">Edit</button>
                    <button class="btn my-1  btn-danger btn-sm" onclick="deletePost(${p.id})">Delete</button>
                </td>
            </tr>`;
                    });
                    document.getElementById("posts").innerHTML = rows || `<tr><td colspan="4">No data</td></tr>`;
                });
        }

        // qo'shish uchun
        function addPost() {
            const title = document.getElementById("title").value.trim();
            const body = document.getElementById("body").value.trim();

            if (!title || !body) return showAlert("Bo'sh bo'lmasin");

            fetch(API, {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "Accept": "application/json"
                    },
                    body: JSON.stringify({
                        title,
                        body
                    })
                })
                .then(res => {
                    if (!res.ok) throw new Error("Qo'shilmadi");
                    return res.json();
                })
                .then(() => {
                    showAlert("Qo'shildi", "success");
                    document.getElementById("title").value = "";
                    document.getElementById("body").value = "";
                    document.getElementById("title").focus();
                    getPosts();
                })
                .catch(e => showAlert(e.message));
        }

        // o'chirish uchun
        function deletePost(id) {
            if (!confirm("O'chirasizmi?")) return;

            fetch(`${API}/${id}`, {
                    method: "DELETE"
                })
                .then(() => {
                    showAlert("O'chirildi", "success");
                    getPosts();
                })
                .catch(() => showAlert("Xato"));
        }

        // o'zgartirish uchun
        function editPost(id, oldT, oldB) {
            const title = prompt("Title:", oldT);
            const body = prompt("Body:", oldB);

            if (!title || !body) return;

            fetch(`${API}/${id}`, {
                    method: "PATCH",
                    headers: {
                        "Content-Type": "application/json",
                        "Accept": "application/json"
                    },
                    body: JSON.stringify({
                        title,
                        body
                    })
                })
                .then(() => {
                    showAlert("Yangilandi", "success");
                    getPosts();
                })
                .catch(() => showAlert("Xato"));
        }

        // batafsil ma'lumot uchun
        function viewPost(id) {
            fetch(`${API}/${id}`)
                .then(res => res.json())
                .then(p => {
                    viewId.textContent = p.id;
                    viewTitle.textContent = p.title;
                    viewBody.textContent = p.body;

                    new bootstrap.Modal(document.getElementById('viewModal')).show();
                });
        }

        function escapeQuotes(str) {
            return str.replace(/'/g, "\\'");
        }

        getPosts();
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
