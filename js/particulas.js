
function iniciarParticulas(){

    const canvas =
    document.getElementById(
        'particles-canvas'
    );

    if(!canvas) return;

    const ctx =
    canvas.getContext('2d');

    canvas.width =
    window.innerWidth;

    canvas.height =
    window.innerHeight;

}
