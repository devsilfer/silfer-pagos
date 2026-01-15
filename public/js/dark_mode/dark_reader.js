import { setLocalStorageItem, getLocalStorageItem, deleteLocalStorageItem } from '../global_functions/localStorage.js'


// $(document).ready(function () {

const cookieValue = getLocalStorageItem('dark_reader');
if (cookieValue) {
    setLocalStorageItem('dark_reader', true);
    $('#btn-darkmode').html('<i class="fa-solid fa-moon me-2"></i>Modo Oscuro');
    $('#btn-darkmode').removeClass('btn-info');
    $('#btn-darkmode').addClass('btn-dark');
    DarkReader.setFetchMethod(window.fetch);
    DarkReader.enable({
        brightness: 100,
        contrast: 90,
        sepia: 10
    });
}




$('#btn-darkmode').click(function () {
    const isEnabled = DarkReader.isEnabled();
    if (getLocalStorageItem('dark_reader')) {
        setLocalStorageItem('dark_reader', false);
        $('#btn-darkmode').html('<i class="fa-solid fa-sun me-2"></i>Modo Claro');
        $('#btn-darkmode').removeClass('btn-dark');
        $('#btn-darkmode').addClass('btn-info');
        DarkReader.disable();
    }
    else {
        setLocalStorageItem('dark_reader', true);
        $('#btn-darkmode').html('<i class="fa-solid fa-moon me-2"></i>Modo Oscuro');
        $('#btn-darkmode').removeClass('btn-info');
        $('#btn-darkmode').addClass('btn-dark');
        DarkReader.setFetchMethod(window.fetch);
        DarkReader.enable({
            brightness: 100,
            contrast: 90,
            sepia: 10
        });
    }
});


// });





