import { initializeDataTable } from "./global/dataTables.js";
import {
  confirmAlert,
  successAlertAuto,
  errorAlert,
  loadingAlert,
} from "./global/alerts.js";
import { sendFetch } from "./global/fetchCall.js";

$(function () {
  var groupId = $("#groupId").val();

  initializeDataTable(
    "#schedulesTable",
    `${BASE_URL}/api/getGroupSchedules`,
    { groupId: groupId },
    [
      { data: "title", className: "id", render: $.fn.dataTable.render.text() },
      { data: "date", render: $.fn.dataTable.render.text() },
      { data: "start", render: $.fn.dataTable.render.text() },
      { data: "end", render: $.fn.dataTable.render.text() },
      { data: "description", className: "d-none d-md-table-cell", render: $.fn.dataTable.render.text() },
    ],
  );
});

$("#formAddSchedule").on("submit", function (e) {
  e.preventDefault();
  let data = $(this).serialize();
  addSchedule(data);
});

const addSchedule = async (data) => {
  loadingAlert();
  try {
    sendFetch(`${BASE_URL}/api/addSchedule`, "POST", {
      scheduleData: data,
    })
      .then((response) => {
        if (!response.ok) {
          throw new Error(
            "Ocurrió un error al realizar la petición: " + response.statusText,
          );
        }
        return response.json(); // Asegúrate de que se está retornando la promesa con la conversión a JSON
      })
      .then((data) => {
        if (data.success) {
          successAlertAuto(data.message);
          $("#formAddSchedule")[0].reset();
          $("#schedulesTable").DataTable().ajax.reload();
        } else {
          errorAlert(data.message);
        }
      });
  } catch (error) {
    errorAlert(error);
  }
};
