<nav class="fixed top-0 z-50 w-full bg-white border-b border-gray-200 dark:bg-gray-800 dark:border-gray-700">
    {{-- <div class="px-2 py-2 lg:px-5 lg:pl-3" style="background-color: #cfe2ff">  --}}
    <div class="px-2 py-2 lg:px-5 lg:pl-3" style="background-color: #001431"> 
        <div class="flex items-center justify-between">
            <div class="flex items-center justify-start rtl:justify-end">
                <button data-drawer-target="logo-sidebar" data-drawer-toggle="logo-sidebar" aria-controls="logo-sidebar" type="button" class="inline-flex items-center p-2 text-sm text-gray-500 rounded-lg sm:hidden hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-gray-200 dark:text-gray-400 dark:hover:bg-gray-700 dark:focus:ring-gray-600">
                    <span class="sr-only">Open sidebar</span>
                    <svg class="w-6 h-6" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path clip-rule="evenodd" fill-rule="evenodd" d="M2 4.75A.75.75 0 012.75 4h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 4.75zm0 10.5a.75.75 0 01.75-.75h7.5a.75.75 0 010 1.5h-7.5a.75.75 0 01-.75-.75zM2 10a.75.75 0 01.75-.75h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 10z"></path>
                    </svg>
                </button>
                <a href="javascript:void(0);" class="flex ms-2 md:me-24">
                    <img src="{{ asset('images/silfersystem/logo-iluminado.png') }}" class="h-8 me-3" alt="Silfersystem Logo" />
                    <span class="self-center text-xl text-white font-semibold sm:text-2xl whitespace-nowrap dark:text-white">Sistema de Pagos</span>
                </a>
            </div>
            <div class="flex items-center">
                <div class="flex items-center ms-2">
                    <div>
                        <button type="button" class="flex text-sm bg-gray-800 rounded-full focus:ring-4 focus:ring-gray-300 dark:focus:ring-gray-600" aria-expanded="false" data-dropdown-toggle="dropdown-user">
                        <span class="sr-only">Abrir Menú de Usuario</span>
                        @php
                            $user_id = Auth::User()->id;
                            $user_nombre = Auth::User()->nombres . ' ' . Auth::User()->apellidos;
                        @endphp
                        <img class="rounded-full" src="{{ url('/security/users/viewLoadPhoto/' . $user_id ) }}" alt="user photo" width="50px" height="50px">
                        </button>
                    </div>
                    <div class="z-50 hidden my-4 text-base list-none bg-white divide-y divide-gray-100 rounded shadow dark:bg-gray-700 dark:divide-gray-600" id="dropdown-user">
                        <div class="px-4 py-3" role="none">
                        <p class="text-sm  dark:text-white" role="none">
                            {{ $user_nombre }}
                        </p>
                        </div>
                        <ul class="py-1" role="none">
                            {{-- <button id="btn-darkmode" class="btn btn-info text-light"><i class="fa-solid fa-sun me-2"></i>Modo Claro</button> --}}
                            <li>
                                <a href="javascript:void(0);" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-white dark:hover:bg-gray-600 dark:hover:text-white" role="menuitem">
                                    <i class="fa-solid fa-user me-2"></i>Perfil
                                </a>
                            </li>
                            <li>
                                <a id="btn-darkmode" href="javascript:void(0);" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-white dark:hover:bg-gray-600 dark:hover:text-white" role="menuitem">
                                    <i class="fa-solid fa-moon me-2"></i>Modo Oscuro
                                </a>
                            </li>
                            <li>
                                <a href="javascript:void(0);" id="btn-logout" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-white dark:hover:bg-gray-600 dark:hover:text-white" role="menuitem">
                                    <i class="fa-solid fa-right-from-bracket me-2"></i>Cerrar Sesión
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>

<aside id="logo-sidebar" class="fixed top-0 left-0 z-40 h-screen pt-20 transition-transform -translate-x-full border-r border-gray-200 sm:translate-x-0 dark:bg-gray-800 dark:border-gray-700" 
    aria-label="Sidebar" style="background-color: #001431; width: 14rem">
    <div class="h-full px-2 pb-4 overflow-y-auto dark:bg-gray-800" style="background-color: #001431">
        <ul class="space-y-2 font-medium">
            @foreach ($sidebarData as $data)
                @if ($data->module_id === 1 && $data->module_status === 'Enabled')
                <li>
                    <button type="button" class="flex items-center w-full px-2 py-3 text-base  transition duration-75 rounded-lg group hover:bg-[#001d47]
                                                text-white dark:text-white dark:hover:bg-gray-700" 
                            aria-controls="dropdown-seguridad" 
                            data-collapse-toggle="dropdown-seguridad">
                        <i class="fa-solid fa-shield-halved fa-xl"></i>
                        <span class="flex-1 ms-2 text-left rtl:text-right whitespace-nowrap">Seguridad</span>
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/>
                        </svg>
                    </button>
                    <ul id="dropdown-seguridad" class="hidden py-2 space-y-2">
                            <li>
                                <a href="{{ route('security.users.index') }}" 
                                    class="flex items-center w-full p-2  transition duration-75 rounded-lg pl-11 group hover:bg-blue-900 text-white dark:text-white dark:hover:bg-gray-700">
                                    → Usuarios
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('security.roles.index') }}" 
                                    class="flex items-center w-full p-2  transition duration-75 rounded-lg pl-11 group hover:bg-blue-900 text-white dark:text-white dark:hover:bg-gray-700">
                                    → Roles
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('security.permissions.index') }}" 
                                    class="flex items-center w-full p-2  transition duration-75 rounded-lg pl-11 group hover:bg-blue-900 text-white dark:text-white dark:hover:bg-gray-700">
                                    → Permisos
                                </a>
                            </li>
                    </ul>
                </li>
                @elseif ($data->module_id === 2 && $data->module_status === 'Enabled')
                <li>
                    <button type="button" class="flex items-center w-full px-2 py-3 text-base  transition duration-75 rounded-lg group hover:bg-[#001d47]
                                                text-white dark:text-white dark:hover:bg-gray-700" 
                                aria-controls="dropdown-clientes" 
                                data-collapse-toggle="dropdown-clientes">
                        <i class="fa-solid fa-address-book fa-xl"></i>
                        <span class="flex-1 ms-2 text-left rtl:text-right whitespace-nowrap">Clientes</span>
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/>
                        </svg>
                    </button>
                    <ul id="dropdown-clientes" class="hidden py-2 space-y-2">
                        <li>
                            <a href="{{ route('crm.contacts.index') }}" 
                                class="flex items-center w-full p-2  transition duration-75 rounded-lg pl-11 group hover:bg-blue-900 text-white dark:text-white dark:hover:bg-gray-700">
                                → Contactos
                            </a>
                        </li>
                    </ul>
                </li>
                @elseif ($data->module_id === 3 && $data->module_status === 'Enabled')
                <li>
                    <button type="button" class="flex items-center w-full px-2 py-3 text-base  transition duration-75 rounded-lg group hover:bg-[#001d47]
                                                text-white dark:text-white dark:hover:bg-gray-700" aria-controls="dropdown-investigacion" data-collapse-toggle="dropdown-investigacion">
                        <i class="fa-solid fa-magnifying-glass fa-xl"></i>
                        <span class="flex-1 ms-2 text-left rtl:text-right whitespace-nowrap">Investigación</span>
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/>
                        </svg>
                    </button>
                    <ul id="dropdown-investigacion" class="hidden py-2 space-y-2">
                            <li>
                                <a href="{{ route('investigation.services.index') }}" 
                                    class="flex items-center w-full p-2  transition duration-75 rounded-lg pl-11 group hover:bg-blue-900 text-white dark:text-white dark:hover:bg-gray-700">
                                    → Servicios
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('investigation.payments.index') }}" 
                                    class="flex items-center w-full p-2  transition duration-75 rounded-lg pl-11 group hover:bg-blue-900 text-white dark:text-white dark:hover:bg-gray-700">
                                    → Pagos
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('investigation.payouts.index') }}" 
                                    class="flex items-center w-full p-2  transition duration-75 rounded-lg pl-11 group hover:bg-blue-900 text-white dark:text-white dark:hover:bg-gray-700">
                                    → Comisiones
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('investigation.report_details.index') }}" 
                                    class="flex items-center w-full p-2  transition duration-75 rounded-lg pl-11 group hover:bg-blue-900 text-white dark:text-white dark:hover:bg-gray-700">
                                    → Reportes en Detalle
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('investigation.reports.index') }}" 
                                    class="flex items-center w-full p-2  transition duration-75 rounded-lg pl-11 group hover:bg-blue-900 text-white dark:text-white dark:hover:bg-gray-700">
                                    → Reportes Gráficos
                                </a>
                            </li>
                    </ul>
                </li>
                @elseif ($data->module_id === 4 && $data->module_status === 'Enabled')
                <li>
                    <button type="button" class="flex items-center w-full px-2 py-3 text-base  transition duration-75 rounded-lg group hover:bg-[#001d47]
                                                text-white dark:text-white dark:hover:bg-gray-700" aria-controls="dropdown-proyectos" data-collapse-toggle="dropdown-proyectos">
                        <i class="fa fa-diagram-project fa-xl"></i>
                        <span class="flex-1 ms-2 text-left rtl:text-right whitespace-nowrap">Proyectos</span>
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/>
                        </svg>
                    </button>
                    <ul id="dropdown-proyectos" class="hidden py-2 space-y-2">
                        <li>
                            <a href="{{ route('project.services.index') }}" 
                                class="flex items-center w-full p-2  transition duration-75 rounded-lg pl-11 group hover:bg-blue-900 text-white dark:text-white dark:hover:bg-gray-700">
                                → Servicios
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('project.payments.index') }}" 
                                class="flex items-center w-full p-2  transition duration-75 rounded-lg pl-11 group hover:bg-blue-900 text-white dark:text-white dark:hover:bg-gray-700">
                                → Pagos
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('project.payouts.index') }}" 
                                class="flex items-center w-full p-2  transition duration-75 rounded-lg pl-11 group hover:bg-blue-900 text-white dark:text-white dark:hover:bg-gray-700">
                                → Comisiones
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('project.report_details.index') }}" 
                                class="flex items-center w-full p-2  transition duration-75 rounded-lg pl-11 group hover:bg-blue-900 text-white dark:text-white dark:hover:bg-gray-700">
                                → Reportes en Detalle
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('project.reports.index') }}" 
                                class="flex items-center w-full p-2  transition duration-75 rounded-lg pl-11 group hover:bg-blue-900 text-white dark:text-white dark:hover:bg-gray-700">
                                → Reportes Gráficos
                            </a>
                        </li>
                    </ul>
                </li>
                @elseif ($data->module_id === 5 && $data->module_status === 'Enabled')
                <li>
                    <button type="button" class="flex items-center w-full px-2 py-3 text-base  transition duration-75 rounded-lg group hover:bg-[#001d47]
                                                text-white dark:text-white dark:hover:bg-gray-700" aria-controls="dropdown-mantenimiento" data-collapse-toggle="dropdown-mantenimiento">
                        <i class="fa-solid fa-gear fa-xl"></i>
                        <span class="flex-1 ms-2 text-left rtl:text-right whitespace-nowrap">Mantenimiento</span>
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/>
                        </svg>
                    </button>
                    <ul id="dropdown-mantenimiento" class="hidden py-2 space-y-2">
                        <li>
                            <a href="{{ route('configuration.careers.index') }}" 
                                class="flex items-center w-full p-2 transition duration-75 rounded-lg pl-11 group hover:bg-blue-900 text-white dark:text-white dark:hover:bg-gray-700">
                                → Carreras
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('configuration.degrees.index') }}" 
                                class="flex items-center w-full p-2 transition duration-75 rounded-lg pl-11 group hover:bg-blue-900 text-white dark:text-white dark:hover:bg-gray-700">
                                → Grados
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('configuration.institutions.index') }}" 
                                class="flex items-center w-full p-2 transition duration-75 rounded-lg pl-11 group hover:bg-blue-900 text-white dark:text-white dark:hover:bg-gray-700">
                                → Instituciones
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('configuration.institution_types.index') }}" 
                                class="flex items-center w-full p-2 transition duration-75 rounded-lg pl-11 group hover:bg-blue-900 text-white dark:text-white dark:hover:bg-gray-700">
                                → Tipos de Institutos
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('configuration.investigation_types.index') }}" 
                                class="flex items-center w-full p-2 transition duration-75 rounded-lg pl-11 group hover:bg-blue-900 text-white dark:text-white dark:hover:bg-gray-700">
                                → Tipos de Investigación
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('configuration.project_types.index') }}" 
                                class="flex items-center w-full p-2 transition duration-75 rounded-lg pl-11 group hover:bg-blue-900 text-white dark:text-white dark:hover:bg-gray-700">
                                → Tipos de Proyecto
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('configuration.payment_types.index') }}" 
                                class="flex items-center w-full p-2 transition duration-75 rounded-lg pl-11 group hover:bg-blue-900 text-white dark:text-white dark:hover:bg-gray-700">
                                → Tipos de Pago
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('configuration.payment_tags.index') }}" 
                                class="flex items-center w-full p-2 transition duration-75 rounded-lg pl-11 group hover:bg-blue-900 text-white dark:text-white dark:hover:bg-gray-700">
                                → Categorías de Pago
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('configuration.currencies.index') }}" 
                                class="flex items-center w-full p-2 transition duration-75 rounded-lg pl-11 group hover:bg-blue-900 text-white dark:text-white dark:hover:bg-gray-700">
                                → Monedas
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('configuration.contact_means.index') }}" 
                                class="flex items-center w-full p-2 transition duration-75 rounded-lg pl-11 group hover:bg-blue-900 text-white dark:text-white dark:hover:bg-gray-700">
                                → Medios de Contacto
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('configuration.service_statuses.index') }}" 
                                class="flex items-center w-full p-2 transition duration-75 rounded-lg pl-11 group hover:bg-blue-900 text-white dark:text-white dark:hover:bg-gray-700">
                                → Estados de Servicio
                            </a>
                        </li>
                    </ul>
                </li> 
                @elseif ($data->module_id === 6 && $data->module_status === 'Enabled')
                <li>
                    <button type="button" class="flex items-center w-full px-2 py-3 text-base  transition duration-75 rounded-lg group hover:bg-[#001d47]
                                                text-white dark:text-white dark:hover:bg-gray-700" 
                            aria-controls="dropdown-egresos" 
                            data-collapse-toggle="dropdown-egresos">
                            <i class="fa-solid fa-money-check-dollar fa-xl"></i>
                        <span class="flex-1 ms-2 text-left rtl:text-right whitespace-nowrap">Egresos</span>
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/>
                        </svg>
                    </button>
                    <ul id="dropdown-egresos" class="hidden py-2 space-y-2">
                        <li>
                            <a href="{{ route('expense.areas.index') }}" 
                                class="flex items-center w-full p-2  transition duration-75 rounded-lg pl-11 group hover:bg-blue-900 text-white dark:text-white dark:hover:bg-gray-700">
                                → Areas
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('expense.expenses.index') }}" 
                                class="flex items-center w-full p-2  transition duration-75 rounded-lg pl-11 group hover:bg-blue-900 text-white dark:text-white dark:hover:bg-gray-700">
                                → Gestionar Gastos
                            </a>
                        </li>
                    </ul>
                </li>
                @endif
            @endforeach
        </ul>
    </div>
</aside>

<script>
    document.addEventListener('DOMContentLoaded', function() {
    const currentPath = window.location.pathname;
    
    // Función para activar un menú padre y su dropdown
    function activateParentMenu(linkElement) {
        // Encontrar el li padre más cercano
        const parentLi = linkElement.closest('li');
        
        // Encontrar el botón dropdown más cercano
        const dropdownButton = parentLi.closest('ul').previousElementSibling;
        if (!dropdownButton) return;
        
        // Encontrar el contenedor del dropdown
        const dropdownId = dropdownButton.getAttribute('aria-controls');
        const dropdownContent = document.getElementById(dropdownId);
        
        // Activar el estilo del botón padre
        dropdownButton.classList.add('bg-[#001d47]');
        
        // Mostrar el dropdown
        dropdownContent.classList.remove('hidden');
        dropdownButton.setAttribute('aria-expanded', 'true');
    }
    
    // Encontrar todos los enlaces del sidebar
    const sidebarLinks = document.querySelectorAll('#logo-sidebar a');
    
    // Revisar cada enlace
    sidebarLinks.forEach(link => {
        const href = link.getAttribute('href');
        // Convertir la ruta del enlace a pathname
        const linkPath = new URL(href, window.location.origin).pathname;
        
        // Si la ruta actual coincide con la ruta del enlace
        if (currentPath === linkPath) {
            // Aplicar estilo al enlace activo
            link.style.color = 'skyblue';
            link.classList.remove('text-white');
            // Activar el menú padre
            activateParentMenu(link);
        }
    });
    
    // Manejar los clics en los botones de dropdown
    const dropdownButtons = document.querySelectorAll('[data-collapse-toggle]');
    dropdownButtons.forEach(button => {
        button.addEventListener('click', () => {
            const dropdownId = button.getAttribute('data-collapse-toggle');
            const dropdown = document.getElementById(dropdownId);
            const isExpanded = button.getAttribute('aria-expanded') === 'true';
            
            // Toggle del dropdown
            dropdown.classList.toggle('hidden');
            button.setAttribute('aria-expanded', !isExpanded);
            
            // Toggle del estilo del botón
            button.classList.toggle('text-blue');
        });
    });
});
</script>