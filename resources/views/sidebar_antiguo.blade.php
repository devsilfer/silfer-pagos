<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@500&display=swap');

    :root {
        --color-barra-lateral: rgb(207, 207, 207);

        --color-texto: rgb(0, 0, 0);
        --color-texto-contenido: rgb(134, 136, 144);

        --color-contenido-hover: rgb(238, 238, 238);
        --color-contenido-hover-texto: rgb(0, 0, 0);

        --color-boton: rgb(0, 0, 0);
        --color-boton-texto: rgb(255, 255, 255);

        --color-linea: rgb(180, 180, 180);

        --color-switch-base: rgb(201, 202, 206);
        --color-switch-circulo: rgb(241, 241, 241);

        --color-scroll: rgb(192, 192, 192);
        --color-scroll-hover: rgb(134, 134, 134);
    }

    .dark-mode {
        --color-barra-lateral: rgb(44, 45, 49);

        --color-texto: rgb(255, 255, 255);
        --color-texto-contenido: rgb(110, 110, 117);

        --color-contenido-hover: rgb(0, 0, 0);
        --color-contenido-hover-texto: rgb(238, 238, 238);

        --color-boton: rgb(255, 255, 255);
        --color-boton-texto: rgb(0, 0, 0);

        --color-linea: rgb(90, 90, 90);

        --color-switch-base: rgb(39, 205, 64);
        --color-switch-circulo: rgb(255, 255, 255);

        --color-scroll: rgb(68, 69, 74);
        --color-scroll-hover: rgb(85, 85, 85);
    }


    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Outfit', sans-serif;
    }

    body {
        height: 100vh;
        width: 100%;
    }

    /*-----------------Menu*/
    .contenido {
        position: fixed;
        width: 50px;
        height: 50px;
        font-size: 30px;
        display: none;
        justify-content: center;
        align-items: center;
        border-radius: 50%;
        cursor: pointer;
        background-color: var(--color-boton);
        color: var(--color-boton-texto);
        right: 15px;
        top: 15px;
        z-index: 100;
    }


    /*----------------Barra Lateral*/
    .barra-lateral {
        position: fixed;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        width: 250px;
        height: 100%;
        overflow: hidden;
        padding: 20px 15px;
        background-color: var(--color-barra-lateral);
        transition: width 0.5s ease, background-color 0.3s ease, left 0.5s ease;
        z-index: 50;
    }

    .mini-barra-lateral {
        width: 80px;
    }

    .barra-lateral span {
        width: 100px;
        white-space: nowrap;
        font-size: 18px;
        text-align: left;
        opacity: 1;
        transition: opacity 0.5s ease, width 0.5s ease;
    }

    .barra-lateral span.oculto {
        opacity: 0;
        width: 0;
    }

    /*------------> Nombre de la página */
    .barra-lateral .nombre-pagina {
        width: 100%;
        height: 45px;
        color: var(--color-texto);
        margin-bottom: 40px;
        display: flex;
        align-items: center;
    }

    .barra-lateral .nombre-pagina ion-icon {
        min-width: 50px;
        font-size: 40px;
        cursor: pointer;
    }

    .barra-lateral .nombre-pagina span {
        margin-left: 5px;
        font-size: 25px;
    }


    /*------------> Botón*/
    .barra-lateral .boton {
        width: 100%;
        height: 45px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: none;
        border-radius: 10px;
        background-color: var(--color-boton);
        color: var(--color-boton-texto);
    }

    .barra-lateral .boton ion-icon {
        min-width: 50px;
        font-size: 25px;
    }


    /*--------------> Menu Navegación*/
    .barra-lateral .navegacion {
        height: 100%;
        overflow-y: auto;
        overflow-x: hidden;
    }

    .barra-lateral .navegacion::-webkit-scrollbar {
        width: 5px;
    }

    .barra-lateral .navegacion::-webkit-scrollbar-thumb {
        background-color: var(--color-scroll);
        border-radius: 5px;
    }

    .barra-lateral .navegacion::-webkit-scrollbar-thumb:hover {
        background-color: var(--color-scroll-hover);
    }

    .barra-lateral .navegacion li {
        list-style: none;
        /* display: flex; */
        margin-bottom: 5px;
    }

    .barra-lateral .navegacion a {
        width: 100%;
        height: 60px;
        display: flex;
        align-items: center;
        text-decoration: none;
        border-radius: 10px;
        color: var(--color-texto-menu);
        padding-left: 10px;
    }

    .barra-lateral .navegacion a:hover {
        background-color: var(--color-contenido-hover);
        color: var(--color-contenido-hover-texto);
    }

    .barra-lateral .navegacion ion-icon {
        min-width: 50px;
        font-size: 20px;
    }

    /*-----------------> Linea*/
    .barra-lateral .linea {
        width: 100%;
        height: 1px;
        margin-top: 15px;
        background-color: var(--color-linea);
    }

    /*----------------> Modo Oscuro*/
    .barra-lateral .modo-oscuro {
        width: 100%;
        margin-bottom: 80px;
        border-radius: 10px;
        display: flex;
        justify-content: space-between;
    }

    .barra-lateral .modo-oscuro .info {
        width: 150px;
        height: 45px;
        overflow: hidden;
        display: flex;
        align-items: center;
        color: var(--color-texto-contenido);
    }

    .barra-lateral .modo-oscuro ion-icon {

        width: 50px;
        font-size: 20px;
    }

    /*--->switch*/
    .barra-lateral .modo-oscuro .switch {
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 50px;
        height: 45px;
        cursor: pointer;
    }

    .barra-lateral .modo-oscuro .base {
        position: relative;
        display: flex;
        align-items: center;
        width: 35px;
        height: 20px;
        background-color: var(--color-switch-base);
        border-radius: 50px;
    }

    .barra-lateral .modo-oscuro .circulo {
        position: absolute;
        width: 18px;
        height: 90%;
        background-color: var(--color-switch-circulo);
        border-radius: 50%;
        left: 2px;
        transition: left 0.5s ease;
    }

    .barra-lateral .modo-oscuro .circulo.prendido {
        left: 15px;
    }

    /*---------------> Usuario*/
    .barra-lateral .usuario {
        width: 100%;
        display: flex;
    }

    .barra-lateral .usuario img {
        width: 50px;
        min-width: 50px;
        border-radius: 10px;
    }

    .barra-lateral .usuario .info-usuario {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        color: var(--color-texto);
        overflow: hidden;
    }

    .barra-lateral .usuario .nombre-email {
        width: 100%;
        display: flex;
        flex-direction: column;
        margin-left: 5px;
    }

    .barra-lateral .usuario .nombre {
        font-size: 15px;
        font-weight: 600;
    }

    .barra-lateral .usuario .email {
        font-size: 13px;
    }

    .barra-lateral .usuario ion-icon {
        font-size: 20px;
    }

    /*--------------> Menu Navegación*/


    /*-------------main*/
    main {
        margin-left: 250px;
        padding: 20px;
        transition: margin-left 0.5s ease;
    }

    main.min-main {
        margin-left: 80px;
    }



    .menu {
        width: 100%;
    }

    .menu .item {
        position: relative;
        cursor: pointer;
    }

    .menu .item a,
    {
    font-size: 16px;
    text-decoration: none;
    /* display: block; */
    padding: 5px 5px;
    line-height: 55px;
    }

    .menu .item a:hover {
        transition: 0.3s ease;
    }


    .menu .item span {
        padding-left: 15px;
    }

    .menu .item a .dropdown {
        /* position: absolute; */
        float: right;
        right: 0;
        margin: 50px;
        transition: 0.3s ease;
    }

    .menu .item .sub-menu {
        /* background: #262627; */
        display: none;
    }

    .menu .item .sub-menu a {
        padding-left: 15px;
    }

    .rotate {
        transform: rotate(90deg);
    }

    .selected-option {
        background-color: var(--color-contenido-hover);
        color: var(--color-contenido-hover-texto);
    }

    /* -------------------------------- */



    /*------------------> Responsive*/
    @media (max-height: 660px) {
        .barra-lateral .nombre-pagina {
            margin-bottom: 5px;
        }

        .barra-lateral .modo-oscuro {
            margin-bottom: 3px;
        }
    }

    @media (max-width: 600px) {
        .barra-lateral {
            position: fixed;
            left: -250px;
        }

        .max-barra-lateral {
            left: 0;
        }

        .menu {
            display: flex;
        }

        .menu ion-icon:nth-child(2) {
            display: none;
        }

        main {
            margin-left: 0;
        }

        main.min-main {
            margin-left: 0;
        }

    }
</style>

<div class="contenido">
    <ion-icon name="menu-outline"></ion-icon>
    <ion-icon name="close-outline"></ion-icon>
</div>

<div class="barra-lateral">
    <div>
        <div class="nombre-pagina">
            {{-- <ion-icon id="cloud" name="cloud-outline"></ion-icon> --}}
            <img id="imgbl" src="{{ asset('images/silfersystem/logo.png') }}" alt="login-icon"
                style="height: 2rem; padding-left: 0.5rem">
            <span style="padding-left: 1rem">Silfersystem</span>
        </div>
    </div>

    <nav class="navegacion">
        <div class="menu">
            <ul style="padding-left: 0rem">
                @foreach ($sidebarData as $data)
                    @if ($data->module_id === 1 && $data->module_status === 'Enabled')
                        <li>
                            <div class="item">
                                <a class="sub-btn"><i
                                        class="fa-solid fa-shield-halved fa-xl"></i><span>Seguridad</span><i
                                        class="fas fa-angle-right dropdown"></i></a>
                                <div class="sub-menu">
                                    <a href="{{ route('security.users.index') }}">► Gestionar Usuarios</a>
                                    <a href="{{ route('security.roles.index') }}">► Gestionar Roles</a>
                                    <a href="{{ route('security.permissions.index') }}">► Gestionar Permisos</a>
                                </div>
                            </div>
                        </li>
                    @elseif ($data->module_id === 2 && $data->module_status === 'Enabled')
                        <li>
                            <div class="item">
                                <a class="sub-btn">
                                    <i class="fa-solid fa-address-book fa-xl"></i><span>CRM</span><i
                                        class="fas fa-angle-right dropdown"></i></a>
                                <div class="sub-menu">
                                    <a href="{{ route('crm.contacts.index') }}">► Gestionar Contactos</a>
                                </div>
                            </div>
                        </li>
                    @elseif ($data->module_id === 3 && $data->module_status === 'Enabled')
                        <li>
                            <div class="item">
                                <a class="sub-btn"><i class="fa fa-book fa-xl"></i><span>Investigación</span><i
                                        class="fas fa-angle-right dropdown"></i></a>
                                <div class="sub-menu">
                                    <a href="{{ route('investigation.services.index') }}">► Gestionar Servicios</a>
                                    <a href="{{ route('investigation.payments.index') }}">► Pagos</a>
                                    <a href="{{ route('investigation.payouts.index') }}">► Gastos</a>
                                    <a href="{{ route('investigation.reports.index') }}">► Reportes</a>
                                    <a href="{{ route('investigation.report_details.index') }}">► Detalles de Reporte</a>
                                </div>
                            </div>
                        </li>
                    @elseif ($data->module_id === 4 && $data->module_status === 'Enabled')
                        <li>
                            <div class="item">
                                <a class="sub-btn"><i class="fa fa-diagram-project fa-xl"></i><span>Proyectos</span><i
                                        class="fas fa-angle-right dropdown"></i></a>
                                <div class="sub-menu">
                                    <a href="{{ route('project.services.index') }}">► Gestionar Servicios</a>
                                    <a href="{{ route('project.payments.index') }}">► Pagos</a>
                                    <a href="{{ route('project.payouts.index') }}">► Gastos</a>
                                    <a href="{{ route('project.reports.index') }}">► Reportes</a>
                                    <a href="{{ route('project.report_details.index') }}">► Detalles de Reporte</a>
                                </div>
                            </div>
                        </li>
                    @elseif ($data->module_id === 5 && $data->module_status === 'Enabled')
                        <li>
                            <div class="item">
                                <a class="sub-btn"><i class="fa-solid fa-gear fa-spin fa-xl"></i><span>Configuración</span><i
                                        class="fas fa-angle-right dropdown"></i></a>
                                <div class="sub-menu">
                                    <a href="{{ route('configuration.careers.index') }}">► Carreras</a>
                                    <a href="{{ route('configuration.degrees.index') }}">► Grados</a>
                                    <a href="{{ route('configuration.institutions.index') }}">► Instituciones</a>
                                    <a href="{{ route('configuration.institution_types.index') }}">► Tipos de Institución</a>
                                    <a href="{{ route('configuration.investigation_types.index') }}">► Tipos de Investigación</a>
                                    <a href="{{ route('configuration.project_types.index') }}">► Tipos de Proyecto</a>
                                    <a href="{{ route('configuration.payment_types.index') }}">► Tipos de Pago</a>
                                    <a href="{{ route('configuration.payment_tags.index') }}">► Categorías de Pago</a>
                                    <a href="{{ route('configuration.currencies.index') }}">► Monedas</a>
                                    <a href="{{ route('configuration.contact_means.index') }}">► Medios de Contacto</a>
                                    <a href="{{ route('configuration.service_statuses.index') }}">► Estados de Servicio</a>
                                </div>
                            </div>
                        </li>
                    @endif
                @endforeach
            </ul>
        </div>
    </nav>
</div>
