"use strict";

$(document).ready(($) => {
    var salasTable = $("#salasTable tbody");
    var catequizandoModalTable = $("#searchCatequizandoModalTable tbody");

    function pesquisaSala() {
        var loading = $(".loading");

        $.ajax({
            url: "cons-catequese/search-salas-catequese",
            type: "GET",
            data: {
                anoCatequeseCombo: $("#anoCatequeseCombo").val(),
            },
            success: (data) => {
                const newTableSalas = [];

                if (data == null || data.length == 0) {
                    alert("Nenhum registro encontrado");
                } else {
                    data.forEach((i) => {
                        newTableSalas.push(
                            "<tr>" +
                                "<td>" +
                                i.id +
                                "</td>" +
                                "<td>" +
                                i.diaEncontro +
                                "</td>" +
                                " <td>" +
                                i.formacao +
                                "</td>" +
                                "<td>" +
                                '<a href="/cons-turma/id=' +
                                i.id +
                                '">' +
                                i.nome +
                                "" +
                                " </a>" +
                                "</td>" +
                                " <td>" +
                                '<button class="btn btn-danger" data-toggle="modal" data-target="#deleteModal" onClick="loadModalDelete(' +
                                i.id +
                                ') ">Excluir</button>' +
                                "</td>" +
                                "</tr>"
                        );
                    });
                    loading.fadeOut("200");
                    salasTable.html(newTableSalas);
                }
            },
        });
    }

    function pesquisaCatequisandos() {
        event.preventDefault();
        $.ajax({
            url: "cons-catequese/search-catequizandos",
            type: "GET",
            data: {
                nome: $("#searchCatequizandoModalTxt").val(),
            },
            dataType: "json",
            success: (data) => {
                const catequizandoTable = [];
                console.log($("#searchCatequizandoModalTxt").val(), data);

                data.forEach((i) => {
                    catequizandoTable.push(
                        "<tr>" +
                            "<td>" +
                            i.id +
                            "</td>" +
                            "<td>" +
                            '<a href="/cons-turma/id=' +
                            i.id +
                            '">' +
                            i.nome +
                            "" +
                            " </a>" +
                            "</td>" +
                            " <td>" +
                            i.responsavel +
                            "</td>" +
                            "</tr>"
                    );
                });

                catequizandoModalTable.html(catequizandoTable);
            },
        });
    }

    function storeCatequizando() {
        event.preventDefault();
        const formResponse = $("#storeCatequizandoForm").serialize();
        $.ajax({
            type: "POST",
            url: $("#storeCatequizandoForm").attr("action"),
            data: formResponse,
            dataType: "JSON",
            success: (data) => {
                alert("Catequizando cadastrado com sucesso");
                $(".close").click();
            },
        });
    }

    function storeCatequista() {
        event.preventDefault();
        const formResponse = $("#storeCatequistaForm").serialize();
        $.ajax({
            type: "POST",
            url: $("#storeCatequistaForm").attr("action"),
            data: formResponse,
            dataType: "JSON",
            success: (data) => {
                alert("Catequista cadastrado com sucesso");
                $(".close").click();
            },
        });
    }

    function storeTurma() {
        event.preventDefault();
        const formResponse = $("#storeTurmaForm").serialize();
        $.ajax({
            type: "POST",
            url: $("#storeTurmaForm").attr("action"),
            data: formResponse,
            dataType: "JSON",
            success: (data) => {
                alert("Catequista cadastrado com sucesso");
                $(".close").click();
            },
        });

        // $('#modal-cad-turmas').removeClass('show')
        pesquisaSala();
    }

    function deleteTurma() {
        event.preventDefault();
        const formResponse = $("#deleteTurmaForm").serialize();

        $.ajax({
            type: "DELETE",
            url: $("#deleteTurmaForm").attr("action"),
            dataType: "JSON",
            data: formResponse,
            success: () => {
                alert("Turma deletada com sucesso");
                $(".close").click();
            },
        });

        pesquisaSala();
    }

    $("#storeCatequizandoForm").submit(() => storeCatequizando());
    $("#storeCatequistaForm").submit(() => storeCatequista());
    $("#storeTurmaForm").submit(() => storeTurma());
    $("#deleteTurmaForm").submit(() => deleteTurma());
    $("#anoCatequeseCombo").on("input", () => pesquisaSala());
    $("#searchCatequizandoModalTxt").on("input", () => pesquisaCatequisandos());

    pesquisaSala();
});

function loadModalDelete(id) {
    $("#deleteModalTitle").html(`Excluir turma ${id}`);
    $("#deleteTurmaText").val(id);

    $("#deleteTurmaForm").attr("action").replace("/0", `/${id}`);
}
