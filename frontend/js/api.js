const Api = {
  fetchStaff: function () {
    return $.getJSON("http://localhost:8000/staff");
  },
  fetchStaffHistory: function (id) {
    return $.getJSON(`http://localhost:8000/history/${id}`);
  },
};
