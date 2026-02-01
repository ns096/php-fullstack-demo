$(document).ready(function () {
  Api.fetchStaff()
    .done(function (data) {
      UI.renderStaff(data);
    })
    .fail(function (err) {
      console.error("Failed to load staff", err);
      $("#staffGrid").html(
        `<p class="text-red-600">Laden der Mitarbeiter fehlgeschlagen.</p>`,
      );
    });
});
