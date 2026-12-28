import { errorAlert } from "./alerts.js";

export function initializeDataTable(element, url, data, columns) {
  $(element).DataTable({
    ordering: false,
    paging: true,
    processing: true,
    destroy: true,
    ajax: {
      url: url,
      type: "GET",
      data: data,
      dataSrc: function (data) {
        if (data.success === false) {
          //errorAlert(data.message);
          return [];
        }
        // Si viene success pero data vacío
        if (!data.data || data.data.length === 0) {
          // Puedes mostrar un alert opcional si lo prefieres
          // errorAlert("No hay datos para mostrar.");
          return [];
        }

        return data.data;
      },
    },
    columns: columns,
  });
}
