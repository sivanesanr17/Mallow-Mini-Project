document.addEventListener('DOMContentLoaded', function() {
    const checkboxes = document.querySelectorAll('.seat-checkbox');
    const selectedSeatsEl = document.getElementById('selectedSeats');
    const totalAmountEl = document.getElementById('totalAmount');

    checkboxes.forEach(checkbox => {
        if (!checkbox.disabled) {
            checkbox.addEventListener('change', function() {
                updateSummary();
                updateSeatAppearance(this);
            });

            updateSeatAppearance(checkbox);
        }
    });

    function updateSeatAppearance(checkbox) {
        const label = document.querySelector(`label[for="seat-${checkbox.value}"]`);
        if (checkbox.checked) {
            label.classList.remove('btn-outline-secondary');
            label.classList.add('btn-primary', 'text-white');
        } else if (checkbox.disabled) {
            label.classList.remove('btn-outline-secondary');
            label.classList.add('bg-danger', 'text-white', 'border-danger');
        } else {
            label.classList.remove('btn-primary', 'text-white');
            label.classList.add('btn-outline-secondary');
        }
    }

    function updateSummary() {
        let seats = [];
        let total = 0;

        checkboxes.forEach(cb => {
            if (cb.checked && !cb.disabled) {
                seats.push(cb.dataset.seat);
                total += parseInt(cb.dataset.price);
            }
        });

        selectedSeatsEl.textContent = seats.length ? seats.join(', ') : 'None';
        totalAmountEl.textContent = total;

        if (seats.length > 0) {
            selectedSeatsEl.classList.add('text-primary');
            selectedSeatsEl.classList.remove('text-muted');
        } else {
            selectedSeatsEl.classList.remove('text-primary');
            selectedSeatsEl.classList.add('text-muted');
        }
    }

    updateSummary();
});
