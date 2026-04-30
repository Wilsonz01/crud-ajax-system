<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
        }

        h1 {
            text-align: center;
            color: white;
            margin-bottom: 30px;
            font-size: 2.5rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }

        .card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        h2 {
            color: #333;
            margin-bottom: 20px;
            font-size: 1.5rem;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: 600;
        }

        input[type="hidden"] {
            display: none;
        }

        input[type="text"] {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        input[type="text"]:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.2);
        }

        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }

        .btn-edit {
            background: #ffc107;
            color: #333;
            padding: 8px 15px;
            margin-right: 5px;
        }

        .btn-edit:hover {
            background: #ffb300;
        }

        .btn-delete {
            background: #dc3545;
            color: white;
            padding: 8px 15px;
        }

        .btn-delete:hover {
            background: #c82333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #e0e0e0;
        }

        tr:hover {
            background: #f8f9ff;
        }

        .empty-message {
            text-align: center;
            padding: 30px;
            color: #999;
            font-style: italic;
        }

        @media (max-width: 600px) {
            body {
                padding: 10px;
            }

            .card {
                padding: 20px;
            }

            h1 {
                font-size: 1.8rem;
            }

            table {
                font-size: 0.9rem;
            }

            th, td {
                padding: 10px;
            }

            .btn {
                padding: 10px 20px;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h1>🎓 Student Management System</h1>

    <div class="card">
        <h2>📝 Student Form</h2>
        
        <input type="hidden" id="id">

        <div class="form-group">
            <label for="name">Student Name</label>
            <input type="text" id="name" placeholder="Enter student name">
        </div>

        <div class="form-group">
            <label for="course">Course</label>
            <input type="text" id="course" placeholder="Enter course name">
        </div>

        <button class="btn btn-primary" onclick="saveData()">💾 Save Student</button>
    </div>

    <div class="card">
        <h2>📋 Student List</h2>
        <table id="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Course</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="tableBody">
            </tbody>
        </table>
    </div>
</div>

<script>
function loadData(){
    fetch("read.php")
    .then(res => res.json())
    .then(data => {
        let tableBody = document.getElementById("tableBody");

        if(data.length === 0){
            tableBody.innerHTML = `
                <tr>
                    <td colspan="4" class="empty-message">No students found. Add your first student above!</td>
                </tr>
            `;
            return;
        }

        tableBody.innerHTML = '';

        data.forEach(student => {
            tableBody.innerHTML += `
                <tr>
                    <td>${student.id}</td>
                    <td><strong>${student.name}</strong></td>
                    <td>${student.course}</td>
                    <td>
                        <button class="btn btn-edit" onclick="editData(${student.id}, '${student.name}', '${student.course}')">✏️ Edit</button>
                        <button class="btn btn-delete" onclick="deleteData(${student.id})">🗑️ Delete</button>
                    </td>
                </tr>
            `;
        });
    });
}

function saveData(){
    let id = document.getElementById("id").value;
    let name = document.getElementById("name").value;
    let course = document.getElementById("course").value;

    if(!name || !course){
        alert("Please fill in all fields!");
        return;
    }

    let url = id ? "update.php" : "create.php";

    fetch(url, {
        method: "POST",
        headers: {"Content-Type":"application/x-www-form-urlencoded"},
        body: `id=${id}&name=${encodeURIComponent(name)}&course=${encodeURIComponent(course)}`
    }).then(() => {
        loadData();
        document.getElementById("id").value = "";
        document.getElementById("name").value = "";
        document.getElementById("course").value = "";
    });
}

function deleteData(id){
    if(confirm("Are you sure you want to delete this student?")){
        fetch("delete.php", {
            method: "POST",
            headers: {"Content-Type":"application/x-www-form-urlencoded"},
            body: `id=${id}`
        }).then(() => loadData());
    }
}

function editData(id, name, course){
    document.getElementById("id").value = id;
    document.getElementById("name").value = name;
    document.getElementById("course").value = course;
    window.scrollTo(0, 0);
}

loadData();
</script>

</body>
</html>
