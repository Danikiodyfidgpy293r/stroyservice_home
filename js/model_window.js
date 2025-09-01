    const btn = document.getElementById("btn");
    const model = document.getElementById("MyModel");
    const close = document.querySelector(".close");

    btn.addEventListener('click', () => {
        model.style.display = "block";
    });

    close.addEventListener('click', () => {
        model.style.display = "none";
    });

    window.addEventListener('click', (event) => {
        if(event.target == model) {
            model.style.display = "none";
        }
    });



