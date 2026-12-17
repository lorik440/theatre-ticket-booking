const picker = document.querySelector('#picker');
if (picker && picker.querySelector('button')) {
    const seats = [...picker.querySelectorAll('input[type=checkbox]:enabled')];
    function updateSeats() {
        const chosen = seats.filter(input => input.checked);
        for (const input of seats) {
            input.disabled = !input.checked && chosen.length >= 10;
            input.closest('label').classList.toggle('limit', input.disabled);
        }
        picker.querySelector('#qty').textContent = chosen.length;
        picker.querySelector('#selected').textContent = chosen.map(input => input.dataset.seat).join(', ') || picker.dataset.empty;
        picker.querySelector('#total').textContent = (chosen.reduce((sum, input) =>
            sum + Math.round(Number(input.dataset.price) * 100), 0) / 100).toFixed(2);
        const confirmButton = picker.querySelector('button');
        confirmButton.disabled = !chosen.length;
        confirmButton.textContent = picker.elements.method.value === 'demo'
            ? picker.dataset.demo + picker.querySelector('#total').textContent + ' €'
            : picker.dataset.submit;
    }
    picker.addEventListener('change', updateSeats);
    window.addEventListener('pageshow', updateSeats);
    updateSeats();
}

const controls = document.querySelector('.controls');
if (controls) {
    const slides = [...document.querySelectorAll('.carousel .hero')];
    const [previous, next, toggle] = controls.querySelectorAll('button');
    let index = 0;
    let timer;
    function move(step) {
        slides[index].hidden = true;
        index = (index + step + slides.length) % slides.length;
        slides[index].hidden = false;
        controls.querySelector('span').textContent = (index + 1) + ' / ' + slides.length;
    }
    function rotate(on) {
        clearInterval(timer);
        timer = on ? setInterval(() => {
            if (!document.hidden && !slides[index].matches(':focus-within')) move(1);
        }, 6500) : null;
        toggle.textContent = on ? controls.dataset.pause : controls.dataset.resume;
    }
    previous.onclick = () => { rotate(false); move(-1); };
    next.onclick = () => { rotate(false); move(1); };
    toggle.onclick = () => rotate(!timer);
    controls.hidden = false;
    rotate(!matchMedia('(prefers-reduced-motion: reduce)').matches);
}
