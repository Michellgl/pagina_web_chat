<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Mensajería Empresarial') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-gray-900 overflow-hidden bg-slate-900">
    
    <div class="flex h-screen w-full overflow-hidden">
        
        <div class="w-[320px] min-w-[320px] bg-slate-900 border-r border-slate-800 flex flex-col shadow-2xl z-10">
            
            <div class="p-5 bg-slate-900">
                <h1 class="text-xl font-bold text-white tracking-tight">Mensajería</h1>
                <p class="text-xs text-slate-400 mt-1">Espacio de trabajo corporativo</p>
            </div>

            <div class="px-4 pb-4 bg-slate-900 border-b border-slate-800">
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                        <svg class="h-5 w-5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </span>
                    <input type="text" placeholder="Buscar contactos..." class="w-full pl-10 pr-4 py-2 rounded-xl bg-slate-800/50 border border-slate-700 text-white placeholder-slate-500 text-sm focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500 transition-all">

                    <div class="mt-3">
                    <button onclick="abrirModalGrupo()"
                class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2 rounded-lg">
                + Crear Grupo
                </button>
                </div>
            </div>

            <div class="flex-1 overflow-y-auto pt-4 scrollbar-thin scrollbar-thumb-slate-700 scrollbar-track-transparent px-3">
                <h3 class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-3 px-1">Tus Contactos</h3>
                
                @if($contactos->isEmpty())
                    <div class="p-4 text-center text-slate-500 text-sm rounded-xl bg-slate-800/30 border border-slate-800/50">
                        Aún no hay usuarios registrados.
                    </div>
                @else
                    @foreach($contactos as $contacto)
                        <a href="{{ route('chat.show', $contacto->id) }}" 
                           class="block flex items-center p-3 mb-1.5 rounded-xl cursor-pointer transition-all duration-200 
                           {{ isset($contactoSeleccionado) && $contactoSeleccionado->id == $contacto->id ? 'bg-slate-800 shadow-md border border-slate-700' : 'hover:bg-slate-800 hover:shadow-md border border-transparent' }} 
                           {{ $contacto->email === 'ai@agente.com' ? 'bg-indigo-900/20 border-indigo-500/30' : '' }} group">
                            
                            <div class="relative flex-shrink-0">
                                @if($contacto->email === 'ai@agente.com')
                                    <div class="h-11 w-11 rounded-xl bg-gradient-to-tr from-cyan-400 to-blue-600 flex items-center justify-center shadow-lg shadow-blue-500/20">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                    </div>
                                @else
                                    <img src="{{ $contacto->avatar ? Storage::url($contacto->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($contacto->name).'&color=fff&background=6366f1' }}" class="h-11 w-11 rounded-xl object-cover shadow-inner" alt="{{ $contacto->name }}">
                                @endif
                                <div class="absolute -bottom-1 -right-1 h-3.5 w-3.5 bg-green-500 rounded-full border-2 border-slate-900"></div>
                            </div>
                            
                            <div class="ml-3 flex-1 overflow-hidden">
                                <div class="flex items-center justify-between">
                                    <h3 class="text-sm font-bold truncate transition-colors {{ $contacto->email === 'ai@agente.com' ? 'text-cyan-400' : (isset($contactoSeleccionado) && $contactoSeleccionado->id == $contacto->id ? 'text-white' : 'text-slate-100 group-hover:text-white') }}">
                                        {{ $contacto->name }}
                                    </h3>
                                </div>
                                <p class="text-[10px] text-slate-400 truncate mt-0.5">
                                    {{ $contacto->email === 'ai@agente.com' ? 'Asistente Virtual Gemini' : $contacto->email }}
                                </p>
                            </div>
                        </a>
                    @endforeach
                @endif
            </div>
            
            <div class="mt-6">
                <h3>GRUPOS</h3>

                @if(isset($groups))
                    @foreach($groups as $group)

                    <a href="/group/{{ $group->id }}"
                    class="flex items-center px-3 py-2 hover:bg-slate-700 rounded-lg text-white">

                        <div class="w-8 h-8 bg-indigo-600 rounded-full flex items-center justify-center mr-2">
                            👥
                        </div>

                        <span>{{ $group->name }}</span>

                    </a>

                    @endforeach
                @endif
                </div>
            </div>
            
        <div class="p-4 bg-slate-950/50 border-t border-slate-800 flex items-center justify-between mt-auto">
                <div class="flex items-center overflow-hidden">
                    <input type="file" id="input-avatar" class="hidden" accept="image/*">
                    <div class="relative group cursor-pointer" onclick="document.getElementById('input-avatar').click()" title="Cambiar foto de perfil">
                        <img id="mi-foto-perfil" 
                             src="{{ auth()->user()->avatar ? Storage::url(auth()->user()->avatar) : 'https://ui-avatars.com/api/?name='.urlencode(auth()->user()->name).'&color=cbd5e1&background=334155' }}" 
                             class="h-9 w-9 rounded-full object-cover border border-slate-600 group-hover:opacity-70 transition-opacity flex-shrink-0" 
                             alt="Mi Perfil">
                        <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                            <svg class="w-4 h-4 text-white drop-shadow-md" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                    </div>
                    <div class="ml-3 truncate">
                        <p class="text-sm font-medium text-white truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-green-400">En línea</p>
                    </div>
                </div>
                
                <form method="POST" action="{{ route('logout') }}" class="ml-2">
                    @csrf
                    <button type="submit" class="p-2 rounded-lg text-slate-400 hover:text-white hover:bg-red-500/20 hover:text-red-400 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    </button>
                </form>
            </div>
        </div>
        <div class="flex flex-col flex-1 bg-[#F8FAFC] relative h-full">
            <div class="absolute inset-0 opacity-[0.03] pointer-events-none" style="background-image: url('https://www.transparenttextures.com/patterns/cubes.png');"></div>
            @if(isset($groupSeleccionado))

            <div class="p-4 border-b border-slate-200 bg-white flex items-center">
                <div class="h-10 w-10 rounded-xl bg-indigo-600 flex items-center justify-center text-white">
                    👥
                </div>

                <div class="ml-4">
                    <h2 class="text-md font-bold text-gray-900">
                        {{ $groupSeleccionado->name }}
                    </h2>

                    <span class="text-xs text-gray-500">
                        Chat de grupo
                    </span>
                </div>
            </div>


            <div id="group-messages" class="flex-1 overflow-y-auto p-6 space-y-4">

    <div id="group-messages" class="flex-1 overflow-y-auto p-6 space-y-4">

        @foreach($groupMessages as $mensaje)

        <div class="flex {{ $mensaje->sender_id == auth()->id() ? 'justify-end' : 'justify-start' }}">

            <div class="bg-white border rounded-2xl px-4 py-2 max-w-md shadow">

                <strong class="text-xs text-indigo-600">
                    {{ $mensaje->sender->name }}
                </strong>

                <p class="text-sm">
                    {{ $mensaje->body }}
                </p>

                <span class="text-[10px] text-gray-400">
                    {{ $mensaje->created_at->format('H:i') }}
                </span>

            </div>
        </div>

        @endforeach

    </div>

    <div class="p-4 border-t bg-white">
        <form action="/group/{{ $groupSeleccionado->id }}/send" method="POST" class="flex gap-2">
            @csrf
            <input type="text" name="body" placeholder="Mensaje al grupo..." class="flex-1 border rounded-lg px-3 py-2">
            <button class="bg-indigo-600 text-white px-4 py-2 rounded-lg">
                Enviar
            </button>
        </form>
    </div>
    @endif
            @if(isset($contactoSeleccionado))
                <div class="p-4 border-b border-slate-200 bg-white/80 backdrop-blur-md flex items-center justify-between z-10 shadow-sm">
                    <div class="flex items-center">
                        @if($contactoSeleccionado->email === 'ai@agente.com')
                            <div class="h-10 w-10 rounded-xl bg-gradient-to-tr from-cyan-400 to-blue-600 flex items-center justify-center shadow-md">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            </div>
                        @else
                            <img src="{{ $contactoSeleccionado->avatar ? Storage::url($contactoSeleccionado->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($contactoSeleccionado->name).'&color=4338ca&background=e0e7ff' }}" class="h-10 w-10 rounded-xl object-cover border border-indigo-200 shadow-sm">
                        @endif
                        <div class="ml-4">
                            <h2 class="text-md font-bold text-gray-900">{{ $contactoSeleccionado->name }}</h2>
                            <span class="text-xs text-cyan-600 font-medium flex items-center">
                                <span class="w-2 h-2 bg-cyan-500 rounded-full mr-1.5 inline-block"></span> {{ $contactoSeleccionado->email === 'ai@agente.com' ? 'IA Siempre Activa' : 'En línea' }}
                            </span>
                        </div>
                    </div>
                </div>
                
                <div id="chat-messages" class="flex-1 overflow-y-auto p-6 space-y-4">
                    @forelse($messages as $mensaje)
                        <div class="flex {{ $mensaje->sender_id === auth()->id() ? 'justify-end' : 'justify-start' }}">
                            <div class="{{ $mensaje->sender_id === auth()->id() ? 'bg-indigo-600 text-white rounded-tr-sm' : ($contactoSeleccionado->email === 'ai@agente.com' ? 'bg-cyan-50 border border-cyan-100 text-slate-800 rounded-tl-sm' : 'bg-white border border-slate-200 text-slate-800 rounded-tl-sm') }} rounded-2xl px-4 py-2.5 max-w-md shadow-sm">
                                
                                @if($mensaje->file_path)
                                    <div class="mb-2">
                                        @if($mensaje->file_type == 'image')
                                            <img src="{{ Storage::url($mensaje->file_path) }}" class="rounded-lg max-w-full h-auto border border-slate-200/20 object-cover">
                                        @elseif($mensaje->file_type == 'video')
                                            <video controls class="rounded-lg max-w-full border border-slate-200/20">
                                                <source src="{{ Storage::url($mensaje->file_path) }}">
                                            </video>
                                        @else
                                            <a href="{{ Storage::url($mensaje->file_path) }}" target="_blank" class="flex items-center gap-2 bg-black/10 p-2 rounded-lg text-sm hover:bg-black/20 transition">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                                <span class="truncate max-w-[150px] font-medium">{{ $mensaje->file_name }}</span>
                                            </a>
                                        @endif
                                    </div>
                                @endif
                                @if($mensaje->body)
                                    <p class="text-sm leading-relaxed">{{ $mensaje->body }}</p>
                                @endif

                                <span class="text-[10px] {{ $mensaje->sender_id === auth()->id() ? 'text-indigo-200' : 'text-slate-400' }} flex justify-end items-center mt-1">
                                    {{ $mensaje->created_at->format('H:i') }}
                                    @if($mensaje->sender_id === auth()->id())
                                        <svg class="w-3.5 h-3.5 ml-1 {{ $mensaje->is_read ? 'text-blue-300' : 'text-indigo-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    @endif
                                </span>
                            </div>
                        </div>
                        @empty
                        <div class="flex justify-center mt-10">
                            <span class="bg-slate-200/50 text-slate-500 text-xs px-3 py-1 rounded-full font-medium"></span>
                        </div>
                @endforelse
                </div>
                <div class="p-4 bg-white/80 backdrop-blur-md border-t border-slate-200 z-10">
                    <form action="{{ route('chat.store', $contactoSeleccionado->id) }}" method="POST" enctype="multipart/form-data" class="flex items-center space-x-3 rounded-2xl bg-slate-100 border border-slate-200 px-2 py-2 shadow-inner">
                        @csrf
                        <button type="button" onclick="document.getElementById('chat-file').click()" class="p-2 text-slate-400 hover:text-indigo-500 transition-colors" title="Adjuntar archivo">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                        </button>
                        <input type="file" name="file" id="chat-file" class="hidden" onchange="actualizarNombreArchivo(this)">
                        
                        <div class="flex-1 flex flex-col">
                            <span id="file-name-display" class="text-[10px] text-indigo-600 font-bold px-3 truncate"></span>
                            <input type="text" name="body" placeholder="Escribe tu mensaje..." autocomplete="off" class="w-full bg-transparent border-none text-gray-900 placeholder-slate-500 focus:ring-0 text-sm px-3">
                        </div>
                        
                        <button type="submit" class="px-5 py-2 rounded-xl bg-indigo-600 text-white font-semibold text-sm hover:bg-indigo-700 transition-colors shadow-sm">
                            Enviar
                        </button>
                    </form>
            
            @else
                <div class="flex-1 flex flex-col items-center justify-center text-center p-8 z-10">
                    <div class="p-5 bg-white rounded-3xl border border-slate-200 mb-6 shadow-sm">
                        <svg class="w-16 h-16 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L3 21V3h10a2 2 0 012 2v2m-2 4h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                    </div>
                    <h2 class="text-2xl font-bold text-slate-800 mb-2">Comienza a chatear</h2>
                    <p class="text-slate-500 max-w-sm text-sm">Selecciona un contacto en el menú lateral para enviar mensajes de forma segura.</p>
                </div>
            @endif
        </div>
    </div>
    

    <script type="module">
        document.addEventListener("DOMContentLoaded", function() {
            var chatBox = document.getElementById("chat-messages");
            if(chatBox) chatBox.scrollTop = chatBox.scrollHeight;
        });

        window.Echo.private('chat.{{ auth()->id() }}')
            .listen('MessageSent', (e) => {
                @isset($contactoSeleccionado)
                    if(e.message.sender_id == {{ $contactoSeleccionado->id }}) {
                        let chatBox = document.getElementById("chat-messages");
                        let contenidoArchivo = '';

                        if(e.message.file_path) {
                            let urlArchivo = `/storage/${e.message.file_path}`;
                            if(e.message.file_type === 'image') {
                                contenidoArchivo = `<div class="mb-2"><img src="${urlArchivo}" class="rounded-lg max-w-full h-auto border border-slate-200/20 object-cover"></div>`;
                            } else if(e.message.file_type === 'video') {
                                contenidoArchivo = `<div class="mb-2"><video controls class="rounded-lg max-w-full border border-slate-200/20"><source src="${urlArchivo}"></video></div>`;
                            } else {
                                contenidoArchivo = `
                                    <div class="mb-2">
                                        <a href="${urlArchivo}" target="_blank" class="flex items-center gap-2 bg-black/10 p-2 rounded-lg text-sm hover:bg-black/20 transition">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                            <span class="truncate max-w-[150px] font-medium">${e.message.file_name}</span>
                                        </a>
                                    </div>`;
                            }
                        }

                        let esIA = "{{ $contactoSeleccionado->email === 'ai@agente.com' }}";
                        let burbujaClase = esIA ? 'bg-cyan-50 border border-cyan-100 text-slate-800 rounded-tl-sm' : 'bg-white border border-slate-200 text-slate-800 rounded-tl-sm';

                        let nuevoMensajeHTML = `
                            <div class="flex justify-start">
                                <div class="${burbujaClase} rounded-2xl px-4 py-2.5 max-w-md shadow-sm">
                                    ${contenidoArchivo}
                                    ${e.message.body ? `<p class="text-sm leading-relaxed">${e.message.body}</p>` : ''}
                                    <span class="text-[10px] text-slate-400 mt-1 block">Ahora mismo</span>
                                </div>
                            </div>
                        `;

                        chatBox.insertAdjacentHTML('beforeend', nuevoMensajeHTML);
                        chatBox.scrollTop = chatBox.scrollHeight;
                    }
                @endisset
            });
    </script>

    <script>
        function actualizarNombreArchivo(input) {
            const display = document.getElementById('file-name-display');
            if (input.files.length > 0) {
                display.innerText = "📎 Archivo: " + input.files[0].name;
            } else {
                display.innerText = "";
            }
        }

        document.getElementById('input-avatar').addEventListener('change', function() {
            if(this.files.length === 0) return;
            let formData = new FormData();
            formData.append('avatar', this.files[0]);
            formData.append('_token', '{{ csrf_token() }}');

            let imgPerfil = document.getElementById('mi-foto-perfil');
            imgPerfil.style.opacity = '0.5';

            fetch('{{ route('avatar.update') }}', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if(data.url) {
                    imgPerfil.src = data.url;
                    imgPerfil.style.opacity = '1';
                }
            })
            .catch(error => {
                imgPerfil.style.opacity = '1';
                alert('Error al actualizar avatar');
            });
        });
        
    </script>
        <div id="modalGrupo"class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/60">
    <div class="bg-white w-[400px] rounded-xl shadow-2xl p-6 relative">
        <h2 class="text-lg font-semibold mb-4">Crear Grupo</h2>
        <form method="POST" action="/groups/store">
            @csrf
            <input
                type="text"
                name="name"
                placeholder="Nombre del grupo"
                class="w-full border rounded-lg p-2 mb-4"
                required
            >
            <p class="text-sm font-medium mb-2">Seleccionar usuarios</p>
            <div class="border rounded-lg p-3 max-h-40 overflow-y-auto">
                @foreach($contactos as $contacto)
                <label class="flex items-center gap-2 mb-2 cursor-pointer">
                    <input
                        type="checkbox"
                        name="contactos[]"
                        value="{{ $contacto->id }}"
                        class="accent-indigo-600">
                    <span>{{ $contacto->name }}</span>
                </label>
                @endforeach
            </div>
            <div class="flex justify-end gap-3 mt-5">
                <button
                    type="button"
                    onclick="cerrarModalGrupo()"
                    class="px-4 py-2 text-gray-600 hover:text-black"
                >
                    Cancelar
                </button>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                    Crear
                </button>
            </div>
        </form>
    </div>
</div>

    <script>
    function abrirModalGrupo(){
        document.getElementById("modalGrupo").classList.remove("hidden");
    }

    function cerrarModalGrupo(){
        document.getElementById("modalGrupo").classList.add("hidden");
    }
    </script>
</body>
</html>