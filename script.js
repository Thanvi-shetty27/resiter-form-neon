$(function () {
  // dark / light theme, remembered on this device
  if (localStorage.getItem("theme") === "dark") $("body").addClass("dark");
  $("#theme").on("click", function () {
    $("body").toggleClass("dark");
    localStorage.setItem("theme", $("body").hasClass("dark") ? "dark" : "light");
  });
  $("#print").on("click", function () { window.print(); });

  // search and branch filter on the registrations page
  $("#search, #filter").on("input change", function () {
    const text = $("#search").val().toLowerCase(), branch = $("#filter").val();
    $("#list tbody tr").each(function () {
      const matches = $(this).text().toLowerCase().includes(text);
      $(this).toggle(matches && (!branch || $(this).data("branch") === branch));
    });
  });

  // multi-step form
  if (!$("#regForm").length) return;
  let step = 0;
  const rules = {
    name: [/^[A-Za-z .]{2,60}$/, "Use letters, spaces and dots"],
    email: [/^\S+@\S+\.\S+$/, "Enter a valid email"],
    phone: [/^[0-9]{10}$/, "Enter 10 digits"],
    usn: [/^[0-9][A-Za-z]{2}[0-9]{2}[A-Za-z]{2}[0-9]{3}$/, "Example: 4PM24CS001"],
    city: [/^[A-Za-z .]{2,50}$/, "Enter a valid city"],
    pincode: [/^[1-9][0-9]{5}$/, "Enter 6 digits"]
  };
  const fields = "input:not([type=checkbox]), select, textarea";

  function check(el) {
    const value = $.trim($(el).val());
    let message = "";
    if (!value) message = "Required";
    else if (rules[el.name] && !rules[el.name][0].test(value)) message = rules[el.name][1];
    else if (el.name === "address" && value.length < 5) message = "Too short";
    else if (el.name === "dob" && new Date(value) > new Date(new Date().setFullYear(new Date().getFullYear() - 15))) message = "Age must be at least 15";
    $(el).toggleClass("invalid", !!message).siblings(".error").remove();
    if (message) $(el).after($("<span class='error'>").text(message));
    return !message;
  }
  function validStep() {
    let ok = true;
    $(".step").eq(step).find(fields).each(function () { if (!check(this)) ok = false; });
    return ok;
  }
  function review() {
    const table = $("#review").empty();
    $("#regForm").find(fields).each(function () {
      const label = $(this).parent().contents().first().text();
      table.append($("<tr>").append($("<th>").text(label), $("<td>").text($(this).val())));
    });
    const skills = $("[name='skills[]']:checked").map(function () { return this.value; }).get();
    table.append($("<tr>").append($("<th>").text("Skills"), $("<td>").text(skills.join(", ") || "None")));
  }
  function show(n) {
    step = n;
    $(".step").hide().eq(n).fadeIn(200);
    $(".steps li").removeClass("on").slice(0, n + 1).addClass("on");
    $("#fill").css("width", (n + 1) * 25 + "%");
    $("#back").toggle(n > 0);
    $("#next").toggle(n < 3);
    $("#send").toggle(n === 3);
    if (n === 3) review();
  }
  $("#next").on("click", function () { if (validStep()) show(step + 1); });
  $("#back").on("click", function () { show(step - 1); });
  $("#clear").on("click", function () {
    $("#regForm")[0].reset();
    $(".error").remove();
    $(".invalid").removeClass("invalid");
    show(0);
  });
  $("#regForm").on("keydown", "input", function (e) {
    if (e.key === "Enter" && step < 3) { e.preventDefault(); $("#next").click(); }
  });
  $("#regForm").on("submit", function (e) {
    if (step < 3 || !$("#agree").is(":checked")) {
      e.preventDefault();
      alert("Please tick the confirmation box.");
    }
  });
  show(0);
});
