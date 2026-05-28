<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mi Perfil</title>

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
    background:hsla(0, 0%, 100%, 0.10);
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

.profile-card{
    background:white;
    padding:30px;
    border-radius:5px;
    box-shadow:0 2px 5px rgba(0,0,0,0.1);
    max-width:600px;
}

.profile-item{
    margin-bottom:20px;
}

.label{
    color:#999;
    font-size:13px;
}

.value{
    font-size:18px;
    color:#2c3e50;
    margin-top:5px;
}

.role{
    background:#1abc9c;
    color:white;
    padding:5px 10px;
    border-radius:5px;
    display:inline-block;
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

    @if(Auth::user()->role == 'admin')

        <a href="/admin/dashboard" class="menu-item">
            Dashboard
        </a>

    @endif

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

    <div class="profile-card">

        <div class="profile-item">
            <div class="label">Nombre</div>
            <div class="value">{{ $user->name }}</div>
        </div>

        <div class="profile-item">
            <div class="label">Email</div>
            <div class="value">{{ $user->email }}</div>
        </div>

        <div class="profile-item">
            <div class="label">Rol</div>

            <div class="value">
                <span class="role">
                    {{ $user->role }}
                </span>
            </div>
        </div>

    </div>

</div>

</body>
</html>