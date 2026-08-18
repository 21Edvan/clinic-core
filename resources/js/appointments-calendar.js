import { Calendar } from 'fullcalendar';

import themePlugin from 'fullcalendar/themes/classic';
import interactionPlugin from 'fullcalendar/interaction';
import dayGridPlugin from 'fullcalendar/daygrid';
import timeGridPlugin from 'fullcalendar/timegrid';
import listPlugin from 'fullcalendar/list';

import esLocale from 'fullcalendar/locales/es';

import 'fullcalendar/skeleton.css';
import 'fullcalendar/themes/classic/theme.css';
import 'fullcalendar/themes/classic/palette.css';

function initAppointmentsCalendar() {
    const calendarElement = document.getElementById(
        'appointments-calendar'
    );

    if (!calendarElement) {
        return;
    }

    if (
        calendarElement.dataset.calendarInitialized
        === 'true'
    ) {
        return;
    }

    const isDark =
        document.documentElement.classList.contains('dark');

    const calendar = new Calendar(
        calendarElement,
        {
            plugins: [
                themePlugin,
                interactionPlugin,
                dayGridPlugin,
                timeGridPlugin,
                listPlugin,
            ],

            locale: esLocale,

            colorScheme: isDark
                ? 'dark'
                : 'light',

            initialView:
                window.innerWidth < 768
                    ? 'timeGridDay'
                    : 'timeGridWeek',

            headerToolbar: {
                start: 'title',
                center: '',
                end: 'today prev,next dayGridMonth,timeGridWeek,timeGridDay listWeek',
            },

            views: {
                timeGridWeek: {
                    buttonText: 'Semana',
                },

                timeGridDay: {
                    buttonText: 'Día',
                },

                dayGridMonth: {
                    buttonText: 'Mes',
                },

                listWeek: {
                    buttonText: 'Lista',
                },
            },

            firstDay: 1,

            allDaySlot: false,

            nowIndicator: true,

            slotMinTime: '07:00:00',

            slotMaxTime: '20:00:00',

            slotDuration: '00:30:00',

            slotLabelInterval: '01:00',

            height: 'auto',

            expandRows: true,

            events:
                calendarElement.dataset.eventsUrl,

            dateClick(info) {
                let scheduledAt;

                if (info.allDay) {
                    scheduledAt =
                        `${info.dateStr}T09:00`;
                } else {
                    scheduledAt =
                        info.dateStr;
                }

                const url = new URL(
                    calendarElement.dataset.createUrl,
                    window.location.origin
                );

                url.searchParams.set(
                    'scheduled_at',
                    scheduledAt
                );

                window.location.href =
                    url.toString();
            },

            eventClick(info) {
                if (!info.event.url) {
                    return;
                }

                info.jsEvent.preventDefault();

                window.location.href =
                    info.event.url;
            },
        }
    );

    calendar.render();

    calendarElement.dataset.calendarInitialized =
        'true';
}

document.addEventListener(
    'DOMContentLoaded',
    initAppointmentsCalendar
);

document.addEventListener(
    'livewire:navigated',
    initAppointmentsCalendar
);