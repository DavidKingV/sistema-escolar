import { initializeDataTable } from "../global/dataTables.js";
import {
  confirmAlert,
  successAlertAuto,
  errorAlert,
  loadingSpinner,
} from "../global/alerts.js";
import { sendFetch } from "../global/fetchCall.js";
import { capitalizeAll } from "../global/validate/index.js";
import { registerLazyModal } from "../utils/modalLoader.js";

registerLazyModal({ modal: "#StutentEditModal", target: "#admissionStudentEditModalFields", url: `${BASE_URL}/student/modal/studentEdit` });

const { escapeHtml } = $.fn.dataTable.util;
const text = (data, visible = true) => ({ data, visible, defaultContent: "", render: $.fn.dataTable.render.text() });

$(function () {
  let canApproveAdmissions = false;

  $("#newAdmissionsTable").DataTable({
    ordering: false,
    paging: true,
    processing: true,
    ajax: {
      url: `${BASE_URL}/admission/getAllNewAdmissions`,
      type: "GET",
      dataSrc: function (data) {
        if (!data.success) {
          Swal.fire({
            icon: "error",
            title: "Error",
            text: data.message,
          });
          return [];
        }
        canApproveAdmissions = data.permissions.canApproveAdmissions;
        return data.data;
      },
    },
    columns: [
      {
        data: null,
        render: function (_data, _type, row) {
          if (!canApproveAdmissions) return "";
          return `<div class="d-flex">
            <button type="button" class="btn btn-circle approveStudent" title="Aprobar solicitud" aria-label="Aprobar solicitud" data-id="${row.id}"><i class="bi bi-check-lg"></i></button>
            <button type="button" class="btn btn-circle btn-danger deleteApplication" title="Eliminar solicitud" aria-label="Eliminar solicitud" data-id="${row.id}"><i class="bi bi-trash"></i></button>
          </div>`;
        },
      },
      {
        data: "controlNo",
        render: (data) =>
          data ? `<input type="text" class="form-control form-control-sm editable-field" name="controlNo" aria-label="Número de control" value="${escapeHtml(data)}">` : "",
      },
      text("firstName"),
      text("lastNames"),
      text("gender", false),
      text("birthday"),
      text("placeBirth", false),
      text("nationality"),
      text("curp"),
      text("age"),
      text("civilStatus", false),
      text("adress", false),
      text("phone"),
      text("email"),
      text("lastStudies", false),
      text("program"),
      {
        data: "pdf",
        render: (data) =>
          data
            ? `<button type="button" class="btn btn-secondary btn-sm ver-pdf" data-pdf="${escapeHtml(data)}">Ver PDF</button>`
            : `<span class="text-muted">Sin archivo</span>`,
      },
    ],
  });
});

function abrirYDescargarPDFBase64(base64Data, nombreArchivo = "documento.pdf") {
  // Decodificar base64 a bytes
  const byteCharacters = atob(base64Data);
  const byteNumbers = new Array(byteCharacters.length);
  for (let i = 0; i < byteCharacters.length; i++) {
    byteNumbers[i] = byteCharacters.charCodeAt(i);
  }
  const byteArray = new Uint8Array(byteNumbers);
  const blob = new Blob([byteArray], { type: "application/pdf" });
  const blobUrl = URL.createObjectURL(blob);

  // --- 1️⃣ Abrir en nueva pestaña ---
  window.open(blobUrl, "_blank");

  // --- 2️⃣ Forzar diálogo de descarga ---
  const link = document.createElement("a");
  link.href = blobUrl;
  link.download = nombreArchivo;
  document.body.appendChild(link);
  link.click();

  // --- 3️⃣ Limpieza ---
  document.body.removeChild(link);
  setTimeout(() => URL.revokeObjectURL(blobUrl), 5000);
}

// Manejar clic en el botón "Ver PDF"
$("#newAdmissionsTable").on("click", ".ver-pdf", function () {
  const base64Data = $(this).data("pdf");
  abrirYDescargarPDFBase64(base64Data);
});

$("#newAdmissionsTable").on("input", ".editable-field", function () {
  let value = $(this).val();
  let name = $(this).attr("name");
  if (name === "controlNo") {
    value = capitalizeAll(value);
    $(this).val(value);
  }
  // Puedes agregar más condiciones si tienes otros campos que necesiten formato
});

$("#newAdmissionsTable").on("click", ".approveStudent", function (e) {
  e.preventDefault();

  let $row = $(this).closest("tr");
  let admissionId = $(this).data("id");
  let table = $("#newAdmissionsTable").DataTable();
  let rowData = table.row($row).data(); // <- Obtiene todos los datos de esa fila

  // Recorremos todos los campos editables de la fila y los almacenamos en un objeto
  $row.find(".editable-field").each(function () {
    let name = $(this).attr("name");
    let value = $(this).val();
    rowData[name] = value;
  });

  // Validar que controlNo no esté vacío
  if (!rowData.controlNo) {
    errorAlert("El número de control no puede estar vacío.");
    return;
  }

  confirmAlert(
    "¿Seguro que desea aprobar esta solicitud?",
    "Sí",
    "No",
    function () {
      sendFetch(`${BASE_URL}/admission/approveAdmission`, "POST", {
        id: admissionId,
        controlNo: rowData.controlNo,
      })
        .then((response) => response.json())
        .then((data) => {
          if (data.success) {
            successAlertAuto("Solicitud aprobada con éxito");
            $("#newAdmissionsTable").DataTable().ajax.reload();
          } else {
            errorAlert(data.message || "Error al aprobar la solicitud");
          }
        })
        .catch(() => {
          errorAlert("Error al conectar con el servidor.");
        });
    },
  );
});

$("#newAdmissionsTable").on("click", ".deleteApplication", function (e) {
  e.preventDefault();
  let admissionId = $(this).data("id");

  confirmAlert(
    "¿Seguro que desea eliminar esta solicitud?",
    "Sí",
    "No",
    function () {
      sendFetch(`${BASE_URL}/admission/deleteAdmission`, "POST", {
        id: admissionId,
      })
        .then((response) => response.json())
        .then((data) => {
          if (data.success) {
            successAlertAuto("Solicitud eliminada con éxito");
            $("#newAdmissionsTable").DataTable().ajax.reload();
          } else {
            errorAlert(data.message || "Error al eliminar la solicitud");
          }
        })
        .catch(() => {
          errorAlert("Error al conectar con el servidor.");
        });
    },
  );
});
