// Comportamiento del tema: menú lateral y valores por defecto de DataTables y SweetAlert2.
// Se carga antes del JS de cada página (Views/scripts.php).
$(function () {
  const $sidebar = $("#sidebar");
  const movil = matchMedia("(max-width: 991.98px)");
  const abrir = (v) => {
    $sidebar.toggleClass("open", v);
    $("#sidebarCollapse").attr("aria-expanded", v);
  };

  if (localStorage.getItem("menu") === "collapsed") $sidebar.addClass("collapsed");

  $("#sidebarCollapse").on("click", function () {
    if (movil.matches) return abrir(!$sidebar.hasClass("open"));
    $sidebar.toggleClass("collapsed");
    localStorage.setItem("menu", $sidebar.hasClass("collapsed") ? "collapsed" : "");
  });
  $(".sidebar-backdrop").on("click", () => abrir(false));
  $(document).on("keydown", (e) => { if (e.key === "Escape" && $sidebar.hasClass("open")) abrir(false); });

  // Con el menú reducido, tocar una sección lo despliega para mostrar sus opciones.
  $sidebar.on("click", ".dropdown-toggle", function () {
    if (!movil.matches) $sidebar.removeClass("collapsed");
  });
});

if ($.fn.dataTable) {
  $.extend(true, $.fn.dataTable.defaults, {
    ordering: false,
    autoWidth: false,
    layout: { topStart: "search", topEnd: null, bottomStart: "info", bottomEnd: "paging" },
    language: {
      search: "Buscar", searchPlaceholder: "Buscar", info: "_START_ a _END_ de _TOTAL_", infoEmpty: "Sin resultados", infoFiltered: "",
      emptyTable: "Todavía no hay registros.", zeroRecords: "Ningún registro coincide con la búsqueda.", processing: "Cargando...",
      paginate: { first: "«", previous: "‹", next: "›", last: "»" },
    },
  });
}

window.Swal = Swal.mixin({ reverseButtons: true, confirmButtonText: "Aceptar", cancelButtonText: "Cancelar" });
