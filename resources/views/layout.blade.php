<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>

<style>
   body {
        background-color: #000000 !important; 
        color: #e6edf3; 

        background-image: radial-gradient(circle at 10% 20%, rgba(255, 69, 0, 0.4) 0%, transparent 50%), 
                          radial-gradient(circle at 90% 80%, rgba(0, 191, 255, 0.4) 0%, transparent 50%); 
        
        background-attachment: fixed;
        min-height: 100vh;
        
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
    }

    /* LOGIN - REGISTER dugmad */
    .auth-buttons a {
        background-color: #ff8c00;
        border-color: #ff8c00;
        color: #ffffff;
        padding: 10px 18px;
        font-size: 1rem;
        font-weight: 600;
        border-radius: 8px;
        margin-left: 10px;
        display: flex;
        align-items: center;
        transition: 0.2s;
        text-decoration: none;
    }

    .auth-buttons a:hover {
        background-color: #ffa500;
        border-color: #ffa500;
        box-shadow: 0 4px 10px rgba(255, 140, 0, 0.4);
        color: white;
    }

    .auth-buttons a svg {
        margin-right: 7px;
    }

    /* SEARCH CONTAINER */
    .search-container {
        background-color: rgba(22, 27, 34, 0.95);
        padding: 40px;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.7);
        max-width: 450px;
        width: 90%;
        text-align: center;
        border: 1px solid rgba(48, 54, 61, 0.8);
        color: #e6edf3;
    }

    .search-container h1 {
        color: #e6edf3;
        margin-bottom: 25px;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .search-container h1 svg {
        color: #00bfff;
        margin-right: 10px;
        filter: drop-shadow(0 0 5px rgba(0, 191, 255, 0.6));
    }

    .form-control {
        background-color: #161b22;
        border: 1px solid #30363d;
        color: #e6edf3;
        padding: 12px 18px;
        font-size: 1.1rem;
        border-radius: 8px;
    }

    .form-control::placeholder {
        color: #8b949e;
    }

    .form-control:focus {
        background-color: #0d1117;
        border-color: #ff8c00;
        box-shadow: 0 0 0 0.1rem rgba(255, 140, 0, 0.25);
        color: #e6edf3;
    }

    .btn-primary {
        background-color: #ff8c00;
        border-color: #ff8c00;
        color: #ffffff;
        padding: 12px 25px;
        font-size: 1.1rem;
        font-weight: 600;
        border-radius: 8px;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
    }

    .btn-primary:hover {
        background-color: #ffa500;
        border-color: #ffa500;
        box-shadow: 0 4px 10px rgba(255, 140, 0, 0.4);
    }
    
    .btn-primary svg {
        margin-right: 8px;
    }
</style>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />

</head>

<body>

    <!-- AUTH BUTTONS GORE DESNO -->
    <div class="position-absolute top-0 end-0 m-3 auth-buttons d-flex">

        @guest
            <a href="{{ route('login') }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-box-arrow-in-right" viewBox="0 0 16 16">
                  <path fill-rule="evenodd" d="M6 3.5a.5.5 0 0 1 .5-.5h6A1.5 1.5 0 0 1 14 4.5v7A1.5 1.5 0 0 1 12.5 13h-6a.5.5 0 0 1 0-1h6a.5.5 0 0 0 .5-.5v-7a.5.5 0 0 0-.5-.5h-6a.5.5 0 0 1-.5-.5z"/>
                  <path fill-rule="evenodd" d="M.146 8.354a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L1.707 7.5H9.5a.5.5 0 0 1 0 1H1.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3z"/>
                </svg> 
                Login
            </a>

            <a href="{{ route('register') }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-person-plus-fill" viewBox="0 0 16 16">
                  <path d="M1 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H1zm11-6a3 3 0 1 0-6 0 3 3 0 0 0 6 0z"/>
                  <path fill-rule="evenodd" d="M13.5 5a.5.5 0 0 1 .5.5V7h1.5a.5.5 0 0 1 0 1H14v1.5a.5.5 0 0 1-1 0V8h-1.5a.5.5 0 0 1 0-1H13V5.5a.5.5 0 0 1 .5-.5z"/>
                </svg>
                Register
            </a>
        @endguest

        @auth
            <span class="me-3 d-flex align-items-center">Zdravo, {{ Auth::user()->name }}</span>

            <a href="{{ route('logout') }}" 
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-box-arrow-right" viewBox="0 0 16 16">
                  <path fill-rule="evenodd" d="M10 12.5a.5.5 0 0 1 .5-.5h4.793l-1.147-1.146a.5.5 0 1 1 .708-.708l2 2a.498.498 0 0 1 0 .707l-2 2a.5.5 0 0 1-.708-.707L15.293 13H10.5a.5.5 0 0 1-.5-.5z"/>
                  <path fill-rule="evenodd" d="M4.5 3A1.5 1.5 0 0 0 3 4.5v7A1.5 1.5 0 0 0 4.5 13h5a.5.5 0 0 1 0 1h-5A2.5 2.5 0 0 1 2 11.5v-7A2.5 2.5 0 0 1 4.5 2h5a.5.5 0 0 1 0 1h-5z"/>
                </svg>
                Logout
            </a>

            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        @endauth

    </div>

    @yield('content')
</body>
</html>
