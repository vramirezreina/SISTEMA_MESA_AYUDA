@extends('layouts.auth_app')
@section('title')
    Iniciar Sesion
@endsection
<script>
    function togglePassword(fieldId, button) {
    const input = document.getElementById(fieldId);
    const icon = button.querySelector('img'); // Cambia 'i' por 'img'

    if (input.type === 'password') {
        input.type = 'text';
        icon.src = "https://w7.pngwing.com/pngs/299/803/png-transparent-close-cross-eye-hidden-vision-commonmat-icon-thumbnail.png"; 
    } else {
        input.type = 'password';
        icon.src = "https://svgsilh.com/svg_v2/1915455.svg"; 
    }
}

</script>

@section('content')

    <div class="card">
        <div class="card-header" ><h4  style="color: #007080">Iniciar Sesion</h4></div>

        <div class="card-body">
            <form method="POST" action="{{ route('login') }}">
                @csrf
                @if ($errors->any())
                    <div class="alert alert-danger p-0">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <div class="form-group">
                    <label for="email">Correo</label>
                    <input aria-describedby="emailHelpBlock" id="email" type="email"
                           class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" name="email"
                           placeholder="Ingresar correo electrónico" tabindex="1"
                           value="{{ (Cookie::get('email') !== null) ? Cookie::get('email') : old('email') }}" autofocus
                           required>
                           
                    <div class="invalid-feedback">
                        {{ $errors->first('email') }}
                    </div>
                </div>

                <div class="form-group">
                    <div class="d-block">
                        <label for="password" class="control-label">Contraseña</label>
                    </div>
                    
                    <div class="input-group-append">
                        <input aria-describedby="passwordHelpBlock" id="password" type="password"
    placeholder="Ingresar Contraseña"
    class="form-control{{ $errors->has('password') ? ' is-invalid': '' }}" name="password"
    tabindex="2" required>

                            <button type="button" class="btn btn-outline-secondary"  onclick="togglePassword('password', this)">
                            <img class="fa-eye" src="https://svgsilh.com/svg_v2/1915455.svg" width="20px" alt="">    
                            </button>

                    </div>   
                    <div class="invalid-feedback">
                        {{ $errors->first('password') }}
                    </div>
                </div>
                
                <div class="form-group">
                    <button type="submit" class="btn btn-lg btn-block" style="background: #c6d219; color: white;" tabindex="4">
                        Login
                    </button>
                </div>
            </form>
        </div>
    </div>
    
@endsection

