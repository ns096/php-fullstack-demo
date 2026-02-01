const UI = {
  renderStaff: function (staff) {
    const $grid = $("#staffGrid");
    $grid.empty();

    staff.sort((a, b) => a.lastName.localeCompare(b.lastName));
    staff.forEach((staff) => {
      const card = this.createStaffCard(staff);
      $grid.append(card);
    });
  },

  createStaffCard: function (staff) {
    const updateDate = new Date(staff.updateDate);
    const lastOrNextUpdate =
      updateDate > Date.now()
        ? "Nächste Aktualisierung"
        : "Letzte Aktualisierung";

    const $card = $(`
      <div class="staff-card bg-white rounded-lg shadow p-4 cursor-pointer hover:shadow-md transition"
           data-staff-id="${staff.staffId}">

        <div class="flex justify-between items-center mb-2 gap-5">
          <div>
            <h2 class="font-semibold text-lg rounded-lg bg-gray-100 px-2 py-1 text-gray-700">
              ${staff.firstName} ${staff.lastName}
            </h2>
          </div>
          <p class="text-sm text-gray-700"><strong>Aktuelle Wochenstunden:</strong> ${staff.weeklyHours}</p>
          <p class="text-sm text-gray-700"><strong>${lastOrNextUpdate}:</strong> ${updateDate.toLocaleDateString()}</p>
        </div>


        <!-- Hidden area for expanded timeline -->
        <div class="staff-timeline hidden mt-4 border-t pt-4"></div>
      </div>
    `);

    // Click handler to expand
    $card.on("click", function (e) {
      // Prevent toggle if clicking inside already-expanded table later
      if ($(e.target).is("table, td, th")) return;

      UI.toggleStaffTimeline($(this), staff);
    });

    return $card;
  },

  toggleStaffTimeline: async function ($card, staff) {
    const history = await Api.fetchStaffHistory(staff.staffId);
    console.log(history);
    const $timeline = $card.find(".staff-timeline");
    $timeline.empty();

    if ($timeline.is(":visible")) {
      $timeline.slideUp();
      return;
    }
    var table = "";
    history.forEach((entry) => {
      table += `
        <tr>
          <td class="px-4 py-2 text-end">${new Date(entry.validFrom).toLocaleDateString()}</td>
          <td class="px-4 py-2 text-end">${entry.weeklyHours}</td>
          <td class="px-4 py-2 text-end">${entry.changeName}</td>
        </tr>
      `;
    });
    var timelineTable = `
      <h3 class="font-semibold mb-2">Einträge für ${staff.firstName}</h3>
      <table class="table-auto w-full">
        <thead>
          <tr>
            <th class="px-4 py-2">Gültig ab</th>
            <th class="px-4 py-2">Wochenstunden</th>
            <th class="px-4 py-2">Geändert von</th>
          </tr>
        </thead>
        <tbody>
          ${table}
        </tbody>
      </table>
    `;
    console.log(timelineTable);
    $timeline.html(timelineTable);
    $timeline.slideDown();
  },
};
