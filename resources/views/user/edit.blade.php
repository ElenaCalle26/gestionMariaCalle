<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Editar Usuario</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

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

.card{
    background:white;
    padding:30px;
    border-radius:5px;
    box-shadow:0 2px 5px rgba(0,0,0,0.1);
    max-width:500px;
}

input, select{
    width:100%;
    padding:10px;
    margin-bottom:15px;
    border:1px solid #ddd;
    border-radius:5px;
}

button{
    width:100%;
    padding:10px;
    background:#1abc9c;
    color:white;
    border:none;
    border-radius:5px;
    cursor:pointer;
}

.back{
    display:inline-block;
    margin-top:15px;
    text-decoration:none;
    color:#2c3e50;
}

</style>
</head>

<body>

<div class="sidebar">

    <div class="logo">
        Gestion_Maria
    </div>

    <a href="/admin/dashboard" class="menu-item">Dashboard</a>
    <a href="/profile" class="menu-item">Mi Perfil</a>

</div>

<div class="main">

    <div class="card">

        <h2>Editar Usuario</h2>

        <form method="POST" action="{{ route('admin.users.update', $user->id) }}">
            @csrf
            @method('PUT')

            <input type="text" name="name" value="{{ $user->name }}" required>
            <input type="text" name="username" value="{{ $user->username }}" required>
            <input type="email" name="email" value="{{ $user->email }}" required>

            <input type="password" name="password" placeholder="Nueva contraseña (opcional)">

            <select name="role">
                <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>User</option>
            </select>

            <button type="submit">Actualizar</button>

        </form>

        <a class="back" href="{{ route('admin.users') }}">← Volver</a>

    </div>

</div>

</body>
</html>