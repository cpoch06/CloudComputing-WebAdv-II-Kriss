<x-adminApp-layout>
    @section('title', 'Calendar')
    <head>
        <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/@fullcalendar/core@5.10.1/main.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/@fullcalendar/daygrid@5.10.1/main.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/@fullcalendar/timegrid@5.10.1/main.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/@fullcalendar/bootstrap@5.10.1/main.min.css" rel="stylesheet">
        <style>
            /* custom-calendar.css */

            body {
                font-family: 'Roboto', sans-serif;
            }

            .fc-toolbar {
                background-color: #f8f9fa;
                padding: 10px;
                border-radius: 5px;
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
                margin-bottom: 20px;
            }

            .fc .fc-toolbar-title {
                font-size: 1.5em;
                color: #333;
                font-weight: bold;
            }

            .fc-button {
                background-color: #007bff;
                border: none;
                color: #fff;
                margin: 0 5px;
                border-radius: 3px;
                transition: background-color 0.3s ease;
            }

            .fc-button:hover {
                background-color: #0056b3;
            }

            .fc-daygrid-event,
            .fc-timegrid-event {
                color: #fff;
                border: none;
                border-radius: 5px;
                transition: background-color 0.3s ease;
            }

            .fc-daygrid-event:hover,
            .fc-timegrid-event:hover {
                opacity: 0.8;
            }

            .fc-daygrid-day,
            .fc-timegrid-slot {
                border: 1px solid #e9ecef;
            }

            .fc-timegrid-axis {
                font-weight: bold;
                color: #495057;
            }

            #calendar {
                background-color: #ffffff;
                padding: 20px;
                border-radius: 10px;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            }

            .fc-timegrid-slot {
                height: 50px !important; /* Adjust the height as needed */
            }
        </style>
    </head>
    <div class="p-4">
        <div id='calendar'></div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/@fullcalendar/core@5.10.1/main.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fullcalendar/daygrid@5.10.1/main.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fullcalendar/timegrid@5.10.1/main.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fullcalendar/bootstrap@5.10.1/main.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('calendar');

            // Function to generate a random color
            function getRandomColor() {
                var letters = '0123456789ABCDEF';
                var color = '#';
                for (var i = 0; i < 6; i++) {
                    color += letters[Math.floor(Math.random() * 16)];
                }
                return color;
            }

            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'timeGridWeek',
                slotMinTime: '08:00:00',
                slotMaxTime: '17:00:00',
                slotDuration: '00:30:00',  // Adjust slot duration as needed
                events: @json($events),
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
                themeSystem: 'bootstrap',
                slotLabelFormat: {
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: false
                },
                eventTimeFormat: {
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: false
                },
                eventClick: function(info) {
                    alert('Details: ' + info.event.title);
                    info.el.style.borderColor = 'red';
                },
                eventDidMount: function(info) {
                    info.el.style.backgroundColor = getRandomColor();
                    info.el.innerHTML = info.event.title;
                },
                height: 'auto',
                contentHeight: 'auto',
                expandRows: true,  // Ensure rows expand to fill available space
                dayMaxEventRows: true,  // Show all events in a day
                responsive: true,
            });
            calendar.render();
        });
    </script>
</x-adminApp-layout>
