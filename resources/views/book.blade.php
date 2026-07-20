<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Book Manager</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
       body{
    background:#111827;
    font-family:'Poppins',sans-serif;
    color:#f3f4f6;
}

.main-card{
    background:#1f2937;
    border:none;
    border-radius:22px;
    box-shadow:0 12px 30px rgba(0,0,0,.35);
}

.title{
    color:#7db5ff;
    font-size:30px;
    font-weight:700;
    h4{
    color:#f8fafc;
}
}

.subtitle{
    color:#9ca3af;
}

.form-label{
    color:#f3f4f6;
    font-weight:500;
}

.form-control{
    background:#374151;
    border:1px solid #4b5563;
    color:white;
    border-radius:12px;
    padding:12px;
}

.form-control::placeholder{
    color:#9ca3af;
}

.form-control:focus{
    background:#374151;
    color:white;
    border-color:#60a5fa;
    box-shadow:0 0 0 .2rem rgba(96,165,250,.25);
}

.btn-custom{
    background:#3b82f6;
    color:white;
    border:none;
    border-radius:12px;
    padding:10px 22px;
    transition:.3s;
}

.btn-custom:hover{
    background:#2563eb;
    color:white;
}

.btn-edit{
    background:#60a5fa;
    color:white;
    border:none;
    border-radius:10px;
    min-width:80px;
}

.btn-edit:hover{
    background:#3b82f6;
    color:white;
}

.btn-delete{
    min-width:90px;
    border-radius:10px;
}

.table{
    margin-top:15px;
}

.table thead th{
    background:#374151;
    color:#93c5fd;
    border:none;
    text-align:center;
}

.table tbody tr td{
    background:#2b3445 !important;
    color:#f8fafc !important;
    border-color:#3f4b5c !important;
}

.table tbody tr:hover td{
    background:#364152 !important;
}

.table td{
    color:#f8fafc !important;
    background:#2b3445 !important;
    text-align:center;
    vertical-align:middle;
    border-color:#3f4b5c !important;
}

.table th{
    border-color:#374151;
}

.aksi-btn{
    display:flex;
    justify-content:center;
    align-items:center;
    gap:8px;
    flex-wrap:nowrap;
}

th:last-child,
td:last-child{
    width:190px;
    white-space:nowrap;
}

hr{
    border-color:#374151;
}

h4{
    color: rgb(196, 193, 193);
}
    </style>

</head>

<body>

<div class="container py-5">

<div class="card main-card">

<div class="card-body p-4">

<h2 class="title">📚 Book Manager</h2>

<p class="subtitle">
CRUD Sederhana menggunakan Laravel 13 & Fetch API (AJAX)
</p>

<div class="mb-4 mt-3">

<span class="badge rounded-pill text-bg-primary">Laravel 13</span>

<span class="badge rounded-pill text-bg-info">Fetch API</span>

<span class="badge rounded-pill text-bg-success">AJAX CRUD</span>

</div>

<div id="notif"></div>

<hr>

<form id="bookForm">

<div class="mb-3">

<label class="form-label">📖 Judul Buku</label>

<input
type="text"
id="judul"
class="form-control"
placeholder="Masukkan judul buku">

</div>

<div class="mb-3">

<label class="form-label">✍ Penulis</label>

<input
type="text"
id="penulis"
class="form-control"
placeholder="Masukkan nama penulis">

</div>

<button
type="submit"
id="submitBtn"
class="btn btn-custom">

➕ Tambah Buku

</button>

</form>

<hr>

<h4 class="mt-4 ">
Daftar Buku
</h4>

<div class="table-responsive">

<table class="table table-hover align-middle">

<thead>

<tr>

<th>No</th>
<th>Judul</th>
<th>Penulis</th>
<th>Aksi</th>

</tr>

</thead>

<tbody id="bookTable">

</tbody>

</table>

</div>
<script>

const form = document.getElementById("bookForm");

let editId = null;

function showNotif(message, type = "success"){

    document.getElementById("notif").innerHTML = `

    <div class="alert alert-${type} alert-dismissible fade show mt-3" role="alert">

        ${message}

        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="alert">
        </button>

    </div>

    `;

    setTimeout(()=>{

        document.getElementById("notif").innerHTML="";

    },3000);

}

loadBooks();

function loadBooks(){

    fetch('/books')

    .then(response => response.json())

    .then(data =>{

        let html = "";

        data.forEach((book,index)=>{

            html += `

            <tr>

                <td>${index+1}</td>

                <td>${book.judul}</td>

                <td>${book.penulis}</td>

                <td>

                    <div class="aksi-btn">

                        <button
                        class="btn btn-edit btn-sm"
                        onclick="editBook(${book.id})">

                        ✏ Edit

                        </button>

                        <button
                        class="btn btn-outline-danger btn-delete btn-sm"
                        onclick="deleteBook(${book.id})">

                        🗑 Hapus

                        </button>

                    </div>

                </td>

            </tr>

            `;

        });

        document.getElementById("bookTable").innerHTML = html;

    });

}

form.addEventListener("submit", function(event){

    event.preventDefault();

    const judul = document.getElementById("judul").value;

    const penulis = document.getElementById("penulis").value;

    const token = document
        .querySelector('meta[name="csrf-token"]')
        .getAttribute('content');

    let url = "/books";

    let method = "POST";

    if(editId !== null){

        url = `/books/${editId}`;

        method = "PUT";

    }

    fetch(url,{

        method:method,

        headers:{

            "Content-Type":"application/json",

            "X-CSRF-TOKEN":token

        },

        body:JSON.stringify({

            judul:judul,

            penulis:penulis

        })

    })

    .then(response=>response.json())

    .then(data=>{

        showNotif(data.message,"success");

        form.reset();

        editId = null;

        document.getElementById("submitBtn").innerHTML="➕ Tambah Buku";

        loadBooks();

    });

});

function editBook(id){

    fetch('/books')

    .then(response=>response.json())

    .then(data=>{

        const book = data.find(item => item.id == id);

        document.getElementById("judul").value = book.judul;

        document.getElementById("penulis").value = book.penulis;

        editId = book.id;

        document.getElementById("submitBtn").innerHTML="✏ Update Buku";

        window.scrollTo({

            top:0,

            behavior:"smooth"

        });

    });
    

}

function deleteBook(id){

    if(!confirm("Yakin ingin menghapus buku ini?")){

        return;

    }

    const token = document
        .querySelector('meta[name="csrf-token"]')
        .getAttribute('content');

    fetch(`/books/${id}`,{

        method:"DELETE",

        headers:{

            "X-CSRF-TOKEN":token

        }

    })

    .then(response=>response.json())

    .then(data=>{

        showNotif(data.message,"success");

        if(editId == id){

            form.reset();

            editId = null;

            document.getElementById("submitBtn").innerHTML = "➕ Tambah Buku";

        }

        loadBooks();

    });

}

</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>