<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		@vite(['resources/css/bootstrap.css', 'resources/js/bootstrap.js'])

<title>@yield('title')</title>

</head>

<body>
	<header>
		<nav>
			<div class="menu">
					<a href="/">Escuela</a>
					<div class="menu-items">
						<ul class="items">
							<li><a href="{{route('home')}}" class="">Home</a></li>
							<li><a href="{{route('cursos.index')}}" class="">Curso</a></li>
							<li><a href="{{route('cursos.nosotros')}}" class="">Nosotros</a></li>
						</ul>
					</div>
				</div>
			</nav>
		</header>
		@yield('content')
		
		</html>
