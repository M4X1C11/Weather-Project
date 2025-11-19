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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" /></head>
<body>
    @yield('content')
</body>
</html>