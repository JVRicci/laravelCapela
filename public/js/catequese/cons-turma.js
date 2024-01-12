$(document).ready(($) => {
    function searchCatequizandoQuery() {
        event.preventDefault();
        const route = $("#searchCatequizandoForm").attr("action");
        const dataForm = $("#searchCatequizandoForm").serialize();

        const tableQuery = [];

        $.ajax({
            type: "GET",
            url: route,
            data: dataForm,
            dataType: "json",
            success: (data) => {
                data.forEach((data) => {
                    var faltaMissa = data.faltaMissa ?? 0;
                    var faltaEncontro = data.faltaEncontro ?? 0;
                    tableQuery.push(
                        '<tr class="border-none">' +
                            "<td>" +
                            '<input type="hidden" name="idC"  value="' +
                            data.id +
                            '">' +
                            data.id +
                            " </td>" +
                            "<td>" +
                            '<a href="/cons-catequizando/id=' +
                            data.id +
                            '">' +
                            data.nome +
                            "</a></td>" +
                            "<td >" +
                            '<h6 id="qtdEncTd">' +
                            faltaEncontro +
                            "</h6>" +
                            "</td>" +
                            "<td>" +
                            '<h6 id="qtdMisTd">' +
                            faltaMissa +
                            "</h6>" +
                            "</td> " +
                            "<td>" +
                            data.ativo +
                            "</td>" +
                            '<td><button class="btn btn-danger btn-sm" id="remov-cateq-btn" onclick="removerCatequizando(' +
                            data.id +
                            ')"' +
                            ' data-toggle="modal" data-target="#remove-catequizando-modal" >Remover</button></td>' +
                            "</tr>"
                    );
                });

                $("#turma-tb tbody").html(tableQuery);
                $(".close").click();
            },
        });
    }

    function searchEncontros(id = 0) {
        var tabela = $("#encontros-table-div table tbody");
        var matriz = [];
        $.ajax({
            method: "GET",
            url: "/cons-turma/listaEncontros/" + id,
            dataType: "json",
            success: (data) => {
                data.forEach((data) => {
                    matriz.push(
                        "<tr id='encontroRow'>" +
                            '<td data-toggle="modal" data-target="#cons-encontro-modal"' +
                            'id="nomeDoEncontroTd" onclick="carregaFaltasEncontro(' +
                            data.id +
                            ')"' +
                            'class="d-inline-block text-truncate" style="max-width: 150px;">' +
                            data.descricao +
                            "</td>" +
                            "<td>" +
                            data.diaEncontro +
                            "</td>" +
                            '<td><button class="btn btn-danger btn-sm" id="remov-cateq-btn" onclick="removerEncontro(' +
                            data.id +
                            ')"' +
                            'data-toggle="modal" data-target="#remove-encontro-modal" >Excluir</button></td>' +
                            "</tr>"
                    );
                });
                tabela.html(matriz);
                $(".close").click();
            },
        });
    }

    function registrarEncontro() {
        event.preventDefault();

        const encontroFormUrl = $("#registrarEncontroForm").attr("action");
        const encontroFormData = $("#registrarEncontroForm").serialize();
        const idTurma = $("#registrarEncontroForm input[name=turmaTxt]").val();

        $.ajax({
            type: "POST",
            url: encontroFormUrl,
            dataType: "json",
            data: encontroFormData,
            success: () => {
                alert("Encontro registrado com sucesso");
                searchCatequizandoQuery();
                searchEncontros(idTurma);
                $(".close").click();
            },
        });
    }

    function registraCatequizandoTurma() {
        event.preventDefault();
        if (
            confirm(
                "Essa seleção possui catequizandos que já pertencem a salas.\n Tem certeza que quer continuar?"
            )
        ) {
            const regisForm = $("#registraCatequizandoTurmaForm");

            event.preventDefault();

            $.ajax({
                type: "POST",
                url: regisForm.attr("action"),
                data: regisForm.serialize(),
                dataType: "JSON",
                success: (data) => {
                    searchCatequizandoQuery();
                    $(".close").click();
                },
            });
            alert("Catequizandos registrados com sucesso");
        }
    }

    function excluirEncontro() {
        // Testar depois

        const idTurma = $("#registrarEncontroForm input[name=turmaTxt]").val();
        event.preventDefault();

        if (confirm("Deseja mesmo excluir esse encontro?")) {
            const form = $("#excluirEncontroForm");

            $.ajax({
                type: "POST",
                url: form.attr("action"),
                data: form.serialize(),
                dataType: "JSON",
                success: (data) => {
                    alert("Encontro excluido com sucesso");
                    searchEncontros(idTurma);
                    searchCatequizandoQuery();
                    $(".close").click();
                },
            });
        }
    }

    function excluirCatequizando() {
        event.preventDefault();

        const form = $("#removeCatequizandoForm");

        if (confirm("Deseja mesmo excluir esse catequizando?"))
            $.ajax({
                type: "POST",
                url: form.attr("action"),
                data: form.serialize(),
                dataType: "JSON",
                success: () => {
                    alert("Catequizando excluido com sucesso.");
                    searchCatequizandoQuery();
                },
            });
    }

    $("#catequizandoTxt").on("input", () => searchCatequizandoQuery());
    $("#alter-cateq-btn").click(() => alterarFaltas());
    $("#registrarEncontroForm").submit(() => registrarEncontro());
    $("#searchCatequizandoForm").submit(() => event.preventDefault());
    $("#excluirEncontroForm").submit(() => excluirEncontro());
    $("#encontroRow").click(() => $("faltasRows").css("display", "block"));
    $("#removeCatequizandoForm").submit(() => excluirCatequizando());
    $("#registraCatequizandoTurmaForm").submit(() =>
        registraCatequizandoTurma()
    );
});

var listaCateq = $("#turma-tb tbody");
var catequizandoTbody = $("#turma-tb tbody").text();

// Funções assyncronas

function alterarFaltas() {
    event.preventDefault();
    const faltaFormUrl = $("#alterarFaltasForm").attr("action");

    const token = $("input[name=_token]").val();

    fetch(faltaFormUrl, {
        headers: {
            "Content-Type": "application/json",
            Accept: "application/json, text-plain, */*",
            "X-Requested-With": "XMLHttpRequest",
            "X-CSRF-TOKEN": token,
        },
        method: "post",
        credentials: "same-origin",
        body: JSON.stringify({
            idC: $(" #idC").val(),
            faltaMTxt: $("#faltaMTxt").val(),
            faltaCTxt: $("#faltaCTxt").val(),
        }),
    })
        .then((data) => {
            // alert('Faltas atualizadas com sucesso\n');
            $("#faltaMTxt").attr("type", "hidden");
            $("#faltaCTxt").attr("type", "hidden");

            var faltaEncontroH = $("#faltaCTxt")
                .closest("td")
                .find("#qtdEncTd");
            var faltaMissaH = $("#faltaMTxt").closest("td").find("#qtdMisTd");

            $("#faltaCTxt")
                .closest("tr")
                .find("#alter-td")
                .css("display", "none");

            faltaEncontroH.text($("#faltaCTxt").val()).css("display", "block");

            faltaMissaH.text($("#faltaMTxt").val()).css("display", "block");
        })
        .catch((error) => {
            alert(error);
        });
}

//outras funções

function removerCatequizando(id) {
    $("#idRemover").val(id);
}

function removerEncontro(id) {
    $("#idRemoverEncontro").val(id);
}

function qtdFalta(id) {
    $(listaCateq)
        .find("tr")
        .each((index, tr) => {
            const idTd = $(tr).find("td:eq(0)").text();
            const form = $(tr).find("form");

            if (idTd == id) {
                form.attr("id", "alterarFaltasForm");
                form.attr("action", "/alterar-falta/" + idTd.trim());
                form.attr("method", "POST");
                form.on("submit", () => alterarFaltas());

                $(tr).find("td input[name=idC]").attr("id", "idC");
                $(tr).find("td input[name=faltaCTxt]").attr("id", "faltaCTxt");
                $(tr).find("td input[name=faltaMTxt]").attr("id", "faltaMTxt");

                let faltaC = $(tr).find("td:eq(2)").text().trim();
                let faltaM = $(tr).find("td:eq(3)").text().trim();

                faltaCL = $(tr).find($("td input[name=faltaCTxt]"));
                faltaML = $(tr).find($("td input[name=faltaMTxt]"));

                faltaCH = $(tr).find($("td #qtdEncTd"));
                faltaMH = $(tr).find($("td #qtdMisTd"));

                faltaCL.prop("type", "number");
                faltaCL.val(faltaC);
                faltaCH.css("display", "none");

                faltaML.prop("type", "number");
                faltaML.val(faltaM);
                faltaMH.css("display", "none");

                $(tr).find("td:eq(5)").css("display", "block");
            } else if (idTd != id) {
                form.attr("id", "");
                form.attr("action", "");
                form.attr("method", "");
                form.on("submit", "");

                let faltaC = $(tr).find("td:eq(2)").text().trim();
                let faltaM = $(tr).find("td:eq(3)").text().trim();

                faltaCL = $(tr).find($("td input[name=faltaCTxt]"));
                faltaCL.attr("id", "");

                faltaML = $(tr).find($("td input[name=faltaMTxt]"));
                faltaML.attr("id", "");

                faltaCH = $(tr).find($("td #qtdEncTd"));
                faltaMH = $(tr).find($("td #qtdMisTd"));

                faltaCL.prop("type", "hidden");
                faltaCL.val(faltaC);
                faltaCH.css("display", "block");

                faltaML.prop("type", "hidden");
                faltaML.val(faltaM);
                faltaMH.css("display", "block");

                $(tr).find("td:eq(5)").css("display", "none");
            }
        });
}

// nesse momento ainda não funcional
function listCatequizando(elemento) {
    var result = [];

    $(catequizandoTbody)
        .find("tr")
        .each((index, tr) => {
            var nomeAtual = $(tr).find("td:eq(2)").html().toLowerCase();

            if (nomeAtual.indexOf(elemento) != -1) {
                result.push(
                    '<form action="/alterar-falta" method="post">' +
                        "@crsf" +
                        "<td>" +
                        [$(tr).find("td:eq(0)").html()] +
                        "</td>" +
                        "<td>" +
                        [$(tr).find("td:eq(1)").html()] +
                        "</td>" +
                        "<td>" +
                        [$(tr).find("td:eq(2)").html()] +
                        "</td>" +
                        "<td>" +
                        [$(tr).find("td:eq(3)").html()] +
                        "</td>" +
                        "<td>" +
                        [$(tr).find("td:eq(4)").html()] +
                        "</td>" +
                        "<td>" +
                        [$(tr).find("td:eq(5)").html()] +
                        "</td>" +
                        "<td>" +
                        [$(tr).find("td:eq(6)").html()] +
                        "</td></tr>" +
                        "</form>"
                );
            }
        });

    if (elemento == "") {
        var catequizArray = result.filter(
            (este, i) => result.indexOf(este) === i
        );
        $("#turma-tb tbody").html(catequizandoTbody);
    } else {
        $("#turma-tb tbody tr").html("");
    }
}

//carrega faltas ao acessar encontro da turma
function carregaFaltasEncontro(id) {
    event.preventDefault();
    url = "/cons-turma/faltasDoEncontro/" + id;

    fetch(url)
        .then((response) => {
            return response.json();
        })
        .then((data) => {
            matriz = [];
            data.forEach((info) => {
                matriz.push("<tr>" + "<td>" + info.nome + "</td>" + "</tr>");
            });
            $("#faltasEncontroTable tbody").html(matriz);
        });
    // .catch(alert("Erro ao carregar informações"));
}
