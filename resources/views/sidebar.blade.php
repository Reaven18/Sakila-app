<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('img/Logo.svg') }}" type="image/svg+xml"/>

    <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Icons+Outlined" />

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<aside class="sidebar sidebar-extended">
    <div class="sidebar-header">
        <div class="sidebar-element-logo">
            <img id="btn-icon-logo" class="sidebar-icon sidebar-icon-logo" src="{{asset('img/Logo.svg')}}">
            <script>
                $(document).ready(function() {
                    $('#btn-icon-logo').click(function() {
                        $('.sidebar').toggleClass('sidebar-extended');
                    });
                });
            </script>
        </div>
    </div>
    <div class="sidebar-container">
        <ul class="sidebar-list">
            <li class="sidebar-element">
                <a href="{{url('/actors')}}" class="sidebar-link">
                    <i class="material-icons sidebar-icon">contacts_product</i>
                    <span class="sidebar-text ">Actores</span>
                </a>
            </li>
            
            <li class="sidebar-element">
                <a href="{{url('/city')}}" class="sidebar-link">
                    <i class="material-icons sidebar-icon">location_city</i>
                    <span class="sidebar-text ">Ciudades</span>
                </a>
            </li>
        </ul>
    </div>
    <div class="sidebar-footer">
        <div class="sidebar-element sidebar-element-user">
            <i class="material-icons sidebar-icon">settings</i>
            <div class="sidebar-hide">
                <h4 class="sidebar-text">Configuración</h4>
                <span class="sidebar-text sidebar-text-info" id="estado">Administrador</span>
            </div>
        </div>

    </div>
</aside>
<div class="principal-container">
    <div class="d-row w-100 " style="background-color: white;height: 90px; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);">
        <div class="d-row w-100" style=" padding:30px; gap:15px; align-items: center; justify-content: flex-end;">

            <div class="d-column " style="align-items: flex-end;">
                <h3>{{ session('first_name') }} {{ session('last_name') }}</h3>
                <p style="font-size: 12px; color: gray;">{{ session('email') }}</p>
            </div>
            <img class="sidebar-icon sidebar-user" src="{{asset('img/Usuario.jpeg')}}">
        </div>
    </div>
