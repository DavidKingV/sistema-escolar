const { escapeHtml } = $.fn.dataTable.util;
const TYPES = { practica: ["Práctica", "text-bg-primary"], academico: ["Clase", "text-bg-secondary"] };
const plural = (n, one, many) => `${n} ${n === 1 ? one : many}`;
// La fecha se arma sin zona horaria para que no cambie de día.
const toDate = (text) => new Date(`${text}T00:00`);

$("#todayLine").text(
  new Date().toLocaleDateString("es-MX", { weekday: "long", day: "numeric", month: "long" }).replace(/^./, (c) => c.toUpperCase()),
);

$.getJSON(`${BASE_URL}/dashboard/getSummary`)
  .done((response) => (response.success ? renderSummary(response.data) : showError(response.message)))
  .fail((xhr) => showError(xhr.responseJSON?.message));

function showError(message) {
  $("#agenda").html(`<li class="empty">${escapeHtml(message || "No se pudieron cargar los datos. Recarga la página.")}</li>`);
}

function renderSummary(data) {
  const practices = data.today.filter((event) => event.type === "practica").length;

  $("#statStudents").text(data.students);
  $("#noteStudents").text(plural(data.activeStudents, "activo", "activos"));
  $("#statTeachers").text(data.teachers);
  $("#noteTeachers").text(`${data.teacherUsers} con usuario activo`);
  if (data.canViewClasses) {
    $("#statClasses").text(data.classes);
    $("#noteClasses").text(data.classes ? `En ${plural(data.classGroups, "grupo", "grupos")}` : "Sin clases programadas");
  } else {
    $("#statClasses").parent().remove();
  }
  $("#statToday").text(data.today.length);
  $("#noteToday").text(data.today.length ? plural(practices, "práctica", "prácticas") : "Nada programado");

  if (data.today.length) {
    const [first] = data.today;
    $("#todayLine").append(document.createTextNode(`. ${plural(data.today.length, "evento", "eventos")} hoy; el primero, ${first.title}, a las ${first.start}.`));
  }

  $("#agenda").html(
    data.upcoming
      .map((event) => {
        const date = toDate(event.date);
        const [label, color] = TYPES[event.type];
        return `<li>
          <span class="date"><b>${date.getDate()}</b>${date.toLocaleDateString("es-MX", { month: "short" })}</span>
          <span><strong>${escapeHtml(event.title)}</strong><small>${escapeHtml([event.start, event.groupName].filter(Boolean).join(", "))}</small></span>
          <span class="badge ${color}">${label}</span></li>`;
      })
      .join("") || '<li class="empty">No hay eventos en los próximos 60 días.</li>',
  );
}

const mobile = innerWidth < 768;

new FullCalendar.Calendar(document.getElementById("calendar"), {
  locale: "es",
  initialView: mobile ? "listMonth" : "dayGridMonth",
  noEventsText: "No hay eventos este mes",
  firstDay: 1,
  height: "auto",
  dayMaxEvents: 2,
  fixedWeekCount: false,
  headerToolbar: { left: "title", right: "today prev,next" },
  buttonText: { today: "Hoy" },
  moreLinkText: (n) => `${n} más`,
  buttonHints: { prev: "Mes anterior", next: "Mes siguiente", today: "Ir a hoy" },
  views: { dayGridMonth: { displayEventTime: false } },
  eventTimeFormat: { hour: "2-digit", minute: "2-digit", hourCycle: "h23" },
  eventDidMount: ({ el, event }) => { el.title = event.title; },
  events: ({ startStr, endStr }, success, failure) =>
    $.getJSON(`${BASE_URL}/dashboard/getEvents`, { start: startStr, end: endStr })
      .done((response) =>
        response.success
          ? success(response.data.map((event) => ({
              title: event.title,
              start: `${event.date}T${event.start}`,
              end: `${event.date}T${event.end}`,
              classNames: [`ev-${event.type}`],
            })))
          : failure(new Error(response.message)),
      )
      .fail((xhr) => failure(new Error(xhr.responseJSON?.message || "No se pudo cargar el calendario."))),
}).render();
