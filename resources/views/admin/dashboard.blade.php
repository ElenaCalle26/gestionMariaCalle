<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Admin</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;}

body{
    font-family:'Segoe UI',sans-serif;
    background:#f5f5f5;
    display:flex;
}

.sidebar{
    width:250px;
    background:#2c3e50;
    color:white;
    min-height:100vh;
    padding:20px;
}

.logo{
    font-size:20px;
    font-weight:bold;
    margin-bottom:30px;
    text-align:center;
    background:rgba(255,255,255,0.1);
    padding:15px;
    border-radius:5px;
}

.menu-item{
    display:block;
    color:white;
    text-decoration:none;
    padding:12px;
    border-radius:5px;
    margin-bottom:10px;
}

.menu-item:hover{
    background:#1abc9c;
}

.main{
    flex:1;
    padding:30px;
}

.title{
    margin-bottom:25px;
}

.title h1{
    color:#2c3e50;
}

.table-container{
    background:white;
    padding:20px;
    border-radius:5px;
    box-shadow:0 2px 5px rgba(0,0,0,0.1);
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#1a2c3d;
    color:white;
    padding:12px;
    text-align:left;
}

td{
    padding:10px;
    border-bottom:1px solid #eee;
}

.role{
    padding:5px 10px;
    border-radius:3px;
    color:white;
    font-size:12px;
}

.admin{
    background:#1a2c3d;
}

.user{
    background:#95a5a6;
}

.logout-btn{
    background:#e74c3c;
    color:white;
    border:none;
    padding:10px 15px;
    border-radius:5px;
    cursor:pointer;
    width:100%;
}
</style>
</head>

<body>

<div class="sidebar">

    <div class="logo">
        Gestion_Maria
    </div>

    <a href="/admin/dashboard" class="menu-item">
        Dashboard
    </a>

    <a href="/profile" class="menu-item">
        Mi Perfil
    </a>

    <form method="POST" action="/logout">
        @csrf
        <button class="logout-btn">
            Cerrar Sesión
        </button>
    </form>

</div>

<div class="main">

    <div class="title">
        <h1>Usuarios del Sistema</h1>
    </div>

    <div class="table-container">

        <table>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Rol</th>
                </tr>
            </thead>

            <tbody>

                @foreach($users as $user)

                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>

                    <td>
                        <span class="role {{ $user->role }}">
                            {{ $user->role }}
                        </span>
                    </td>
                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

</body>
</html>