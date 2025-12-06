import { Calendar } from '@fullcalendar/core';
import dayGridPlugin from '@fullcalendar/daygrid';
import interactionPlugin from '@fullcalendar/interaction';

export function initializeBookingCalendar(element, allowedDays, minDate, maxDate, onDateSelect) {
    if (!element) return;

    // Parse allowed days
    const allowedDaysArray = Array.isArray(allowedDays)
        ? allowedDays.map(d => parseInt(d))
        : JSON.parse(allowedDays).map(d => parseInt(d));

    // Create calendar
    const calendar = new Calendar(element, {
        plugins: [dayGridPlugin, interactionPlugin],
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth'
        },
        validRange: {
            start: minDate,
            end: maxDate
        },
        datesSet: function(info) {
            // Update available/unavailable dates
            updateDateStyling(info.view.el, allowedDaysArray);
        },
        dateClick: function(info) {
            const dayOfWeek = info.date.getDay();

            if (allowedDaysArray.includes(dayOfWeek)) {
                // Format date as YYYY-MM-DD
                const year = info.date.getFullYear();
                const month = String(info.date.getMonth() + 1).padStart(2, '0');
                const day = String(info.date.getDate()).padStart(2, '0');
                const formattedDate = `${year}-${month}-${day}`;

                onDateSelect(formattedDate);
            } else {
                const dayNames = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
                const allowedDayNames = allowedDaysArray
                    .map(d => dayNames[d])
                    .join(', ');
                alert(`This sacrament is only available on: ${allowedDayNames}`);
            }
        },
        dayCellDidMount: function(info) {
            const dayOfWeek = info.date.getDay();

            if (!allowedDaysArray.includes(dayOfWeek)) {
                info.el.classList.add('fc-daycell-disabled');
                info.el.style.backgroundColor = '#f3f4f6';
                info.el.style.opacity = '0.5';
                info.el.style.pointerEvents = 'none';
            }
        }
    });

    calendar.render();
    return calendar;
}

function updateDateStyling(viewEl, allowedDaysArray) {
    const dayCells = viewEl.querySelectorAll('[data-date]');

    dayCells.forEach(cell => {
        const dateStr = cell.getAttribute('data-date');
        if (!dateStr) return;

        const date = new Date(dateStr + 'T00:00:00');
        const dayOfWeek = date.getDay();

        if (!allowedDaysArray.includes(dayOfWeek)) {
            cell.classList.add('fc-daycell-disabled');
            cell.style.backgroundColor = '#f3f4f6';
            cell.style.opacity = '0.5';
            cell.style.pointerEvents = 'none';
        } else {
            cell.classList.remove('fc-daycell-disabled');
            cell.style.backgroundColor = '';
            cell.style.opacity = '';
            cell.style.pointerEvents = '';
        }
    });
}
