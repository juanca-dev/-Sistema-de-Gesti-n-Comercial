$(function () {
  var Cliente = {
    _Init: {
      fnStart: function () {
        Cliente._KeyBoard.fnKeyPress();
        Cliente._Search.fnPersona();
        Cliente._Date.fnFechaNacimiento();
        fnControl();
        function fnControl() {
          $("#btnInsertarCliente").on("click", function () {
            let cAccion = $(this).find("span").text();
            Cliente._InsertUpdate.fnInsUpdCliente(cAccion);
          });
          $("#btnNuevaCliente").click(function () {
            Cliente._Clear.fnCliente();
          });
          $("#btnBusNroDoc").on("click", function () {
            Cliente._Object.fnClienteByDNI();
          });
          $("#btnBusNroDocApi").on("click", function () {
            Cliente._Object.fnClienteInfoNroDocumentoApiRest();
          });
        }
      },
    },
    _Clear: {
      fnCliente: function () {
        $(
          "#txtcPerDocNro,#txtcPerDireccion,#txtdPerFecNacimiento,#txtcPerNatApePaterno,#txtcPerNatApeMaterno,#txtcPerNombre",
        ).val("");
        $("#cbonPerNatSexo,#cbonPerNatEstadoCivil").val("");
        $("#txtcPerDocNro").focus();
        $("#chkbPerEstado").iCheck("check");
        $("#btnInsertarCliente span").html("Guardar");
        $("#txtnPersonaID").val("GENERADO");
        $("#FrmCliente").parsley().reset();
        $("#tabpanel ul li a:first").css({ cursor: "pointer" });
        $("#tabpanel ul li a[href=#tab-search]").unbind("click", false);
        $("#btnBusNroDoc").show();
        if ($("#iconBusNroDoc").hasClass("fa-question")) {
          $("#txtcPerDocNro").prop({ disabled: false, value: "" });
          $("#iconBusNroDoc").removeClass("fa-question").addClass("fa-search");
          $("#btnBusNroDoc").attr({
            "data-title": "Buscar DNI",
            "data-original-title": "Buscar DNI",
          });
        }
      },
    },
    _Date: {
      fnFechaNacimiento: function () {
        // Lógica de fecha si se requiere
      },
    },
    _KeyBoard: {
      fnKeyPress: function () {
        $("#txtscPerDocNro,#txtcPerDocNro").keypress(function (event) {
          return Uti.KeyBoard.Numbers(event);
        });
        $(
          "#txtscPerFullName,#txtcPerNatApePaterno,#txtcPerNatApeMaterno,#txtcPerNombre",
        ).keypress(function (event) {
          return Uti.KeyBoard.Letters(event);
        });
      },
    },
    _InsertUpdate: {
      fnInsUpdCliente: function (cAccion) {
        $(
          "#FrmCliente #txtcPerDocNro,#txtcPerNatApePaterno,#txtcPerNatApeMaterno,#txtcPerNombre",
        ).attr({ "data-parsley-required": "true" });
        $("#FrmCliente").parsley().validate();
        if ($("#FrmCliente").parsley().isValid()) {
          var ObjCliente = Object();
          ObjCliente.cAccion = $.trim(cAccion);
          ObjCliente.nPersonaID =
            $("#txtnPersonaID").val() == "GENERADO"
              ? 0
              : $("#txtnPersonaID").val();
          ObjCliente.cPerDocNro = $.trim($("#txtcPerDocNro").val());
          ObjCliente.cPerApePaterno = $.trim($("#txtcPerNatApePaterno").val());
          ObjCliente.cPerApeMaterno = $.trim($("#txtcPerNatApeMaterno").val());
          ObjCliente.cPerNombre = $.trim($("#txtcPerNombre").val());
          ObjCliente.dPerFecNacimiento = $("#txtdPerFecNacimiento").val();
          ObjCliente.nPerNatSexo = $("#cbonPerNatSexo").val();
          ObjCliente.nPerNatEstadoCivil = $("#cbonPerNatEstadoCivil").val();
          ObjCliente.nPerRelEstado = $("#chkbPerEstado").is(":checked") ? 1 : 0;
          ObjCliente.nPerRelTipo = 16;
          ObjCliente.cPerDireccion = $.trim($("#txtcPerDireccion").val());
          $.ajax({
            url: Uti.Url.Base + "persona/natural/InsUpdNatural",
            type: "POST",
            data: { natural: ObjCliente },
            beforeSend: function () {
              Uti.Modal.Process("open");
            },
            success: function (response) {
              var resultado = JSON.parse(response);
              Uti.Modal.Message(
                resultado.Title,
                resultado.Description,
                resultado.Type,
                resultado.Function,
              );
              if (resultado.Type == "Exito") {
                Cliente._Clear.fnCliente();
                $("#dtCliente").dataTable()._fnAjaxUpdate();
              }
            },
            error: function (error) {
              Uti.Modal.Message(
                Uti.Message.Title.AssistantOperation,
                Uti.Message.Description.ErrorAjax,
                Uti.Message.Type.Error,
              );
            },
            complete: function (complete) {
              Uti.Modal.Process();
            },
          });
        }
      },
    },
    _ChangeState: {
      fnCliente: function (nPersonaID, nPerRelEstado) {
        $.ajax({
          url: Uti.Url.Base + "persona/natural/ChangeEstadoNatural",
          type: "POST",
          data: {
            nPersonaID: nPersonaID,
            nPerRelEstado: nPerRelEstado,
            nPerRelTipo: 16,
          },
          beforeSend: function () {
            Uti.Modal.Process("open");
          },
          success: function (response) {
            var resultado = JSON.parse(response);
            Uti.Modal.Message(
              resultado.Title,
              resultado.Description,
              resultado.Type,
              resultado.Function,
            );
            if (resultado.Type == "Exito") {
              Cliente._Clear.fnCliente();
              $("#dtCliente").dataTable()._fnAjaxUpdate();
            }
          },
          error: function (error) {
            Uti.Modal.Message(
              Uti.Message.Title.AssistantOperation,
              Uti.Message.Description.ErrorAjax,
              Uti.Message.Type.Error,
            );
          },
          complete: function (complete) {
            Uti.Modal.Process();
          },
        });
      },
    },
    _Object: {
      fnClienteByID: function (nPersonaID) {
        $.ajax({
          url: Uti.Url.Base + "persona/natural/ObjectNatural",
          type: "POST",
          data: { nPersonaID: nPersonaID, nPerRelTipo: 16 },
          beforeSend: function () {
            Uti.Modal.Process(
              "open",
              Uti.Message.Description.LoadingInformation,
            );
          },
          success: function (response) {
            var resultado = JSON.parse(response);
            Cliente._Clear.fnCliente();
            $("#txtnPersonaID").val(resultado.nPersonaID);
            $("#txtcPerDocNro").val($.trim(resultado.cPerDocNro));
            $("#txtdPerFecNacimiento").val(resultado.dPerFecNacimiento);
            $("#txtcPerNatApePaterno").val($.trim(resultado.cPerNatApePaterno));
            $("#txtcPerNatApeMaterno").val($.trim(resultado.cPerNatApeMaterno));
            $("#txtcPerNombre").val($.trim(resultado.cPerNombre));
            $("#cbonPerNatSexo").val(
              resultado.nPerNatSexo > 0 ? resultado.nPerNatSexo : "",
            );
            $("#cbonPerNatEstadoCivil").val(
              resultado.nPerNatEstadoCivil > 0
                ? resultado.nPerNatEstadoCivil
                : "",
            );
            $("#chkbPerEstado").iCheck(
              resultado.nPerRelEstado == 1 ? "check" : "uncheck",
            );
            $("#txtcPerDireccion").val($.trim(resultado.cPerDireccion));
            $("#btnInsertarCliente span").html("Editar&nbsp;&nbsp;");
            $("#tabpanel ul li a:first").css({ cursor: "not-allowed" });
            $("#tabpanel ul li a[href=#tab-search]").bind("click", false);
            $("#tabpanel ul li a[href=#tab-register]").tab("show");
            $("#btnBusNroDoc").hide();
          },
          error: function (error) {
            Uti.Modal.Message(
              Uti.Message.Title.AssistantSearch,
              Uti.Message.Description.ErrorAjax,
              Uti.Message.Type.Error,
            );
          },
          complete: function (complete) {
            Uti.Modal.Process();
          },
        });
      },
      fnClienteByDNI: function () {
        if ($("#txtcPerDocNro").val().length < 8) {
          $("#txtcPerDocNro").focus();
          return;
        }
        if ($("#iconBusNroDoc").hasClass("fa-question")) {
          $("#txtcPerDocNro").prop({ disabled: false, value: "" });
          $("#iconBusNroDoc").removeClass("fa-question").addClass("fa-search");
          $("#btnBusNroDoc").attr({
            "data-title": "Buscar DNI",
            "data-original-title": "Buscar DNI",
          });
          $("#txtnPersonaID").val("GENERADO");
          $(
            "#txtcPerNatApePaterno,#txtcPerDireccion,#txtcPerNatApeMaterno,#txtcPerNombre,#txtdPerFecNacimiento",
          ).prop({ value: "", disabled: false });
          $("#cbonPerNatSexo,#cbonPerNatEstadoCivil").prop({
            value: "",
            disabled: false,
          });
          $("#chkbPerEstado").iCheck("check");
          $("#txtcPerDocNro").focus();
        } else {
          $.ajax({
            url: Uti.Url.Base + "persona/natural/ObjectNaturalByDni",
            type: "POST",
            data: { cPerDocNro: $("#txtcPerDocNro").val() },
            beforeSend: function () {
              Uti.Modal.Process(
                "open",
                Uti.Message.Description.LoadingInformation,
              );
            },
            success: function (response) {
              if ($.trim(response) == "null" || response == null) {
                $("#txtcPerDocNro").attr("disabled", true);
                $("#iconBusNroDoc")
                  .removeClass("fa-search")
                  .addClass("fa-question");
                $("#btnBusNroDoc").attr({
                  "data-title": "Nueva busqueda DNI",
                  "data-original-title": "Nueva busqueda DNI",
                });
                $("#txtnPersonaID").val("GENERADO");
                $(
                  "#txtcPerNatApePaterno,#txtcPerDireccion,#txtcPerNatApeMaterno,#txtcPerNombre,#txtdPerFecNacimiento",
                ).prop({ value: "", disabled: false });
                $("#cbonPerNatSexo,#cbonPerNatEstadoCivil").prop({
                  value: "",
                  disabled: false,
                });
                $("#chkbPerEstado").iCheck("check");
                $("#txtdPerFecNacimiento").focus();
              } else {
                var resultado = JSON.parse(response);
                Cliente._Clear.fnCliente();
                $("#txtnPersonaID").val(resultado.nPersonaID);
                $("#txtcPerDocNro").val($.trim(resultado.cPerDocNro));
                $("#txtdPerFecNacimiento").val(resultado.dPerFecNacimiento);
                $("#txtcPerNatApePaterno").val(
                  $.trim(resultado.cPerNatApePaterno),
                );
                $("#txtcPerNatApeMaterno").val(
                  $.trim(resultado.cPerNatApeMaterno),
                );
                $("#txtcPerNombre").val($.trim(resultado.cPerNombre));
                $("#cbonPerNatSexo").val(
                  resultado.nPerNatSexo > 0 ? resultado.nPerNatSexo : "",
                );
                $("#cbonPerNatEstadoCivil").val(
                  resultado.nPerNatEstadoCivil > 0
                    ? resultado.nPerNatEstadoCivil
                    : "",
                );
                $("#chkbPerEstado").iCheck("check");
                $("#txtcPerDireccion").val($.trim(resultado.cPerDireccion));
                $("#txtcPerDocNro").attr("disabled", true);
                $("#iconBusNroDoc")
                  .removeClass("fa-search")
                  .addClass("fa-question");
              }
            },
            error: function (error) {
              Uti.Modal.Message(
                Uti.Message.Title.AssistantSearch,
                Uti.Message.Description.ErrorAjax,
                Uti.Message.Type.Error,
              );
            },
            complete: function (complete) {
              Uti.Modal.Process();
            },
          });
        }
      },
      fnClienteInfoNroDocumentoApiRest: function () {
        if ($("#txtcPerDocNro").val().length < 8) {
          $("#txtcPerDocNro").focus();
          return;
        }
        if ($("#iconBusNroDoc").hasClass("fa-question")) {
          $("#txtcPerDocNro").prop({ disabled: false, value: "" });
          $("#iconBusNroDoc").removeClass("fa-question").addClass("fa-search");
          $("#btnBusNroDoc").attr({
            "data-title": "Buscar DNI",
            "data-original-title": "Buscar DNI",
          });
          $("#txtnPersonaID").val("GENERADO");
          $(
            "#txtcPerNatApePaterno,#txtcPerDireccion,#txtcPerNatApeMaterno,#txtcPerNombre,#txtdPerFecNacimiento",
          ).prop({ value: "", disabled: false });
          $("#cbonPerNatSexo,#cbonPerNatEstadoCivil").prop({
            value: "",
            disabled: false,
          });
          $("#chkbPerEstado").iCheck("check");
          $("#txtcPerDocNro").focus();
        } else {
          $.ajax({
            url: Uti.Url.Base + "persona/natural/consultaDni",
            type: "POST",
            data: { cPerDocNro: $("#txtcPerDocNro").val() },
            beforeSend: function () {
              Uti.Modal.Process(
                "open",
                Uti.Message.Description.LoadingInformation,
              );
            },
            success: function (resultado) {
              // Si el resultado viene como texto, lo convertimos a objeto
              if (typeof resultado === "string")
                resultado = JSON.parse(resultado);

              // Creamos una variable para apuntar a los datos,
              // probando si vienen directo o dentro de 'data' o 'success'
              var d = resultado.data ? resultado.data : resultado;

              // Si la API de Decolecta devuelve 'nombres' (en minúscula)
              if (d.nombres || d.nombre) {
                $("#chkbPerEstado").iCheck("check");
                $("#txtcPerDocNro").attr("disabled", true);
                $("#iconBusNroDoc")
                  .removeClass("fa-search")
                  .addClass("fa-question");

                // Llenamos los campos probando nombres de variables comunes
                $("#txtcPerNombre").val($.trim(d.nombres || d.nombre));
                $("#txtcPerNatApePaterno").val(
                  $.trim(d.apellidoPaterno || d.apellido_paterno || d.paterno),
                );
                $("#txtcPerNatApeMaterno").val(
                  $.trim(d.apellidoMaterno || d.apellido_materno || d.materno),
                );

                // Cerramos el modal de aviso si se abrió
                Uti.Modal.Process();
              } else {
                Uti.Modal.Message(
                  Uti.Message.Title.AssistantSearch,
                  "DNI no encontrado en el padrón.",
                  Uti.Message.Type.Aviso,
                );
              }
            },
            error: function (error) {
              Uti.Modal.Message(
                Uti.Message.Title.AssistantSearch,
                Uti.Message.Description.ErrorAjax,
                Uti.Message.Type.Error,
              );
            },
            complete: function (complete) {
              Uti.Modal.Process();
            },
          });
        }
      },
    },
    _Search: {
      fnPersona: function () {
        Cliente._fnDatatable();
        $("#txtscPerDocNro,#txtscPerFullName")
          .keyup(function (event) {
            var keyCode = event.keyCode ? event.keyCode : event.which;
            if (!(keyCode == 32 || keyCode == "32")) {
              if ($.trim($(this).val()) != "") {
                Cliente._fnDatatable();
              }
            }
          })
          .keydown(function (event) {
            var keyCode = event.keyCode ? event.keyCode : event.which;
            if (keyCode == 8 || keyCode == "8") {
              var count = 0;
              if ($.trim($(this).val()) != "") {
                count = 1;
                Cliente._fnDatatable();
              } else {
                if (count == 1) {
                  Cliente._fnDatatable();
                }
              }
            }
          });
      },
    },
    _fnDatatable: function () {
      var table = $("#dtCliente").dataTable({
        oLanguage: {
          sUrl: Uti.DataTable.sUrl,
        },
        bProcessing: true,
        bServerSide: true,
        iDisplayLength: Uti.DataTable.iDisplayLength.NumRows15,
        sDom: "<r>t<Fp>",
        bJQueryUI: false,
        bAutoWidth: false,
        bDestroy: true,
        sServerMethod: "POST",
        sAjaxSource: Uti.Url.Base + "persona/natural/DatatableClienteAll",
        fnServerParams: function (aoData) {
          aoData.push(
            { name: "scPerDocNro", value: $.trim($("#txtscPerDocNro").val()) },
            { name: "scPerFullName", value: $("#txtscPerFullName").val() },
          );
        },
        sPaginationType: "full_numbers",
        columns: [],
        aoColumnDefs: [
          { bSortable: false, aTargets: [0], sClass: "text-center" },
          { bSortable: false, aTargets: [1], sClass: "text-left" },
          { bSortable: false, aTargets: [2], sClass: "text-left" },
          { bSortable: false, aTargets: [3], sClass: "text-center" },
          { bSortable: false, aTargets: [4], sClass: "actions text-center" },
          { bSortable: false, aTargets: [5], sClass: "actions text-center" },
        ],
        bSort: false,
        rowCallback: function (row, data, dataIndex) {
          $(row)
            .find("a[name=linkEditar]")
            .click(function () {
              Cliente._Object.fnClienteByID($(this).attr("tabindex"));
            })
            .tooltip();
          $(row)
            .find("a[name=linkDesactivar]")
            .click(function () {
              Cliente._ChangeState.fnCliente($(this).attr("tabindex"), 0);
            })
            .tooltip();
          $(row)
            .find("a[name=linkActivar]")
            .click(function () {
              Cliente._ChangeState.fnCliente($(this).attr("tabindex"), 1);
            })
            .tooltip();
        },
      });
    },
  };
  Cliente._Init.fnStart();
});
