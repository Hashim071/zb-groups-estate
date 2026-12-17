// ----------------------------
// ✅ Font Switcher (Manual Uncomment)
// ----------------------------
// By default Poppins lag raha hai (style.css me set hai)

// Agar Roboto chahiye to ye uncomment kar do
// document.body.style.fontFamily = "'Roboto', sans-serif";

// Agar wapas Poppins chahiye to ye uncomment kar do
// document.body.style.fontFamily = "'Poppins', sans-serif";

// Agar Times New Roman chahiye to ye uncomment kar do
// document.body.style.fontFamily = "'Times New Roman', Times, serif";

// Agar Arial chahiye to ye uncomment kar do
// document.body.style.fontFamily = "Arial, sans-serif";

// Agar Calibri chahiye to ye uncomment kar do
// document.body.style.fontFamily = "'Calibri', sans-serif";

// Agar Helvetica chahiye to ye uncomment kar do
// document.body.style.fontFamily = "'Helvetica', sans-serif";

// Agar Open Sans chahiye to ye uncomment kar do
// document.body.style.fontFamily = "'Open Sans', sans-serif";

// Agar Lato chahiye to ye uncomment kar do
// document.body.style.fontFamily = "'Lato', sans-serif";

// Agar Montserrat chahiye to ye uncomment kar do
// document.body.style.fontFamily = "'Montserrat', sans-serif";

// Agar Verdana chahiye to ye uncomment kar do
// document.body.style.fontFamily = "Verdana, sans-serif";


// ----------------------------
// ✅ DOM Ready
// ----------------------------
document.addEventListener("DOMContentLoaded", () => {
  // ----------------------------
  // ✅ Sidebar Toggle Script
  // ----------------------------
  const toggleBtn = document.getElementById("toggleBtn");
  const sidebar = document.getElementById("sidebar");

  if (toggleBtn && sidebar) {
    toggleBtn.addEventListener("click", () => {
      // Desktop (collapse) aur Mobile (active) dono handle karo
      if (window.innerWidth <= 768) {
        sidebar.classList.toggle("active");  // mobile slide-in / slide-out
      } else {
        sidebar.classList.toggle("collapsed"); // desktop collapse
      }
    });
  }

  // ----------------------------
  // ✅ Chart.js Example
  // ----------------------------
  const chartElement = document.getElementById('myChart');
  if (chartElement) {
    const ctx = chartElement.getContext('2d');
    new Chart(ctx, {
      type: 'line',
      data: {
        labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
        datasets: [
          {
            label: 'Orders',
            data: [12, 19, 10, 15, 22, 30, 25],
            borderColor: 'rgba(54, 162, 235, 1)',
            backgroundColor: 'rgba(54, 162, 235, 0.2)',
            borderWidth: 2,
            tension: 0.4,
            fill: true
          },
          {
            label: 'Revenue',
            data: [200, 300, 250, 400, 350, 500, 450],
            borderColor: 'rgba(40, 167, 69, 1)',
            backgroundColor: 'rgba(40, 167, 69, 0.2)',
            borderWidth: 2,
            tension: 0.4,
            fill: true
          }
        ]
      },
      options: {
        responsive: true,
        plugins: {
          legend: { position: 'top' }
        },
        scales: {
          y: { beginAtZero: true }
        }
      }
    });
  }

  //Barchart.js
  const barCtx = document.getElementById('barChart').getContext('2d');
  new Chart(barCtx, {
    type: 'bar',
    data: {
      labels: ['Electronics', 'Clothes', 'Food', 'Furniture', 'Toys'],
      datasets: [{
        label: 'Sales ($)',
        data: [500, 300, 400, 200, 250],
        backgroundColor: ['#007bff', '#28a745', '#ffc107', '#dc3545', '#6f42c1']
      }]
    },
    options: {
      responsive: true,
      plugins: { legend: { display: false } },
      scales: { y: { beginAtZero: true } }
    }
  });

  //Pie Chart Card
  const pieCtx = document.getElementById('pieChart').getContext('2d');
  new Chart(pieCtx, {
    type: 'pie',
    data: {
      labels: ['Completed', 'Pending', 'Cancelled'],
      datasets: [{
        data: [60, 25, 15],
        backgroundColor: ['#28a745', '#ffc107', '#dc3545']
      }]
    }
  });
  //doughnutCtx
  const doughnutCtx = document.getElementById('doughnutChart').getContext('2d');
  new Chart(doughnutCtx, {
    type: 'doughnut',
    data: {
      labels: ['Direct', 'Referral', 'Social', 'Email'],
      datasets: [{
        data: [45, 25, 20, 10],
        backgroundColor: ['#007bff', '#17a2b8', '#ffc107', '#6f42c1']
      }]
    }
  });
  //Radar
  const radarCtx = document.getElementById('radarChart').getContext('2d');
  new Chart(radarCtx, {
    type: 'radar',
    data: {
      labels: ['Communication', 'Speed', 'Accuracy', 'Creativity', 'Teamwork'],
      datasets: [{
        label: 'Team A',
        data: [80, 90, 70, 85, 95],
        backgroundColor: 'rgba(54, 162, 235, 0.2)',
        borderColor: 'rgba(54, 162, 235, 1)'
      }, {
        label: 'Team B',
        data: [70, 80, 85, 60, 75],
        backgroundColor: 'rgba(255, 99, 132, 0.2)',
        borderColor: 'rgba(255, 99, 132, 1)'
      }]
    }
  });
  //Mixed
  const mixedCtx = document.getElementById('mixedChart').getContext('2d');
  new Chart(mixedCtx, {
    data: {
      labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'],
      datasets: [{
        type: 'bar',
        label: 'Orders',
        data: [20, 35, 40, 30, 50, 60, 70],
        backgroundColor: 'rgba(54, 162, 235, 0.5)'
      }, {
        type: 'line',
        label: 'Revenue',
        data: [200, 300, 400, 350, 500, 700, 800],
        borderColor: '#28a745',
        fill: false
      }]
    },
    options: { responsive: true }
  });
  //Polar
  const polarCtx = document.getElementById('polarChart').getContext('2d');
  new Chart(polarCtx, {
    type: 'polarArea',
    data: {
      labels: ['North', 'South', 'East', 'West', 'Central'],
      datasets: [{
        data: [120, 90, 70, 110, 60],
        backgroundColor: [
          'rgba(54, 162, 235, 0.6)',
          'rgba(255, 99, 132, 0.6)',
          'rgba(255, 206, 86, 0.6)',
          'rgba(75, 192, 192, 0.6)',
          'rgba(153, 102, 255, 0.6)'
        ],
        borderColor: '#fff',
        borderWidth: 2
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { position: 'right' }
      }
    }
  });
  //bubbleCtx
  const bubbleCtx = document.getElementById('bubbleChart').getContext('2d');
  new Chart(bubbleCtx, {
    type: 'bubble',
    data: {
      datasets: [
        {
          label: 'Region A',
          data: [
            { x: 10, y: 20, r: 12 },
            { x: 25, y: 15, r: 10 },
            { x: 30, y: 25, r: 15 }
          ],
          backgroundColor: 'rgba(54, 162, 235, 0.6)'
        },
        {
          label: 'Region B',
          data: [
            { x: 15, y: 10, r: 8 },
            { x: 20, y: 30, r: 14 },
            { x: 35, y: 22, r: 18 }
          ],
          backgroundColor: 'rgba(255, 99, 132, 0.6)'
        }
      ]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { position: 'top' }
      },
      scales: {
        x: {
          title: { display: true, text: 'Revenue (k$)' },
          beginAtZero: true
        },
        y: {
          title: { display: true, text: 'Customers (count)' },
          beginAtZero: true
        }
      }
    }
  });
  //scatterCtx
  const scatterCtx = document.getElementById('scatterChart').getContext('2d');
  new Chart(scatterCtx, {
    type: 'scatter',
    data: {
      datasets: [
        {
          label: 'Q1',
          data: [
            { x: 100, y: 120 },
            { x: 200, y: 180 },
            { x: 300, y: 250 },
            { x: 400, y: 300 }
          ],
          backgroundColor: 'rgba(54, 162, 235, 0.7)'
        },
        {
          label: 'Q2',
          data: [
            { x: 150, y: 130 },
            { x: 250, y: 200 },
            { x: 350, y: 270 },
            { x: 450, y: 330 }
          ],
          backgroundColor: 'rgba(255, 99, 132, 0.7)'
        }
      ]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { position: 'top' }
      },
      scales: {
        x: {
          title: { display: true, text: 'Revenue ($k)' },
          beginAtZero: true
        },
        y: {
          title: { display: true, text: 'Expenses ($k)' },
          beginAtZero: true
        }
      }
    }
  });
  //areaCtx
  const areaCtx = document.getElementById('areaChart').getContext('2d');

  // ✅ Gradient Background
  const gradient = areaCtx.createLinearGradient(0, 0, 0, 200);
  gradient.addColorStop(0, 'rgba(54, 162, 235, 0.5)');
  gradient.addColorStop(1, 'rgba(54, 162, 235, 0)');

  new Chart(areaCtx, {
    type: 'line',
    data: {
      labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'],
      datasets: [{
        label: 'Active Users',
        data: [100, 200, 300, 500, 700, 900, 1200],
        fill: true,
        backgroundColor: gradient,
        borderColor: 'rgba(54, 162, 235, 1)',
        borderWidth: 2,
        tension: 0.4,
        pointBackgroundColor: '#fff',
        pointBorderColor: 'rgba(54, 162, 235, 1)',
        pointHoverRadius: 6
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { display: true, position: 'top' }
      },
      scales: {
        y: { beginAtZero: true }
      }
    }
  });
  // ----------------------------
  // ✅ Table Pagination Script
  // ----------------------------
  const rowsPerPage = 10; // har page par kitne records dikhne chahiye
  const table = document.getElementById("ordersTable");
  if (table) {
    const tbody = table.getElementsByTagName("tbody")[0];
    const rows = tbody.getElementsByTagName("tr");
    const pagination = document.getElementById("pagination");
    const totalPages = Math.ceil(rows.length / rowsPerPage);

    let currentPage = 1;

    function showPage(page) {
      // sab rows hide
      for (let i = 0; i < rows.length; i++) {
        rows[i].style.display = "none";
      }

      // selected page ke rows show karo
      const start = (page - 1) * rowsPerPage;
      const end = start + rowsPerPage;
      for (let i = start; i < end && i < rows.length; i++) {
        rows[i].style.display = "";
      }

      // active pagination button set karo
      const pageLinks = document.querySelectorAll("#pagination li");
      pageLinks.forEach((li, index) => {
        li.classList.remove("active");
        if (index === page) {
          li.classList.add("active");
        }
      });
    }

    function setupPagination() {
      pagination.innerHTML = "";

      // Previous button
      const prevLi = document.createElement("li");
      prevLi.className = "page-item";
      prevLi.innerHTML = `<a class="page-link" href="#">Previous</a>`;
      prevLi.addEventListener("click", (e) => {
        e.preventDefault();
        if (currentPage > 1) {
          currentPage--;
          showPage(currentPage);
        }
      });
      pagination.appendChild(prevLi);

      // Page numbers
      for (let i = 1; i <= totalPages; i++) {
        const li = document.createElement("li");
        li.className = "page-item";
        li.innerHTML = `<a class="page-link" href="#">${i}</a>`;
        li.addEventListener("click", (e) => {
          e.preventDefault();
          currentPage = i;
          showPage(currentPage);
        });
        pagination.appendChild(li);
      }

      // Next button
      const nextLi = document.createElement("li");
      nextLi.className = "page-item";
      nextLi.innerHTML = `<a class="page-link" href="#">Next</a>`;
      nextLi.addEventListener("click", (e) => {
        e.preventDefault();
        if (currentPage < totalPages) {
          currentPage++;
          showPage(currentPage);
        }
      });
      pagination.appendChild(nextLi);
    }

    setupPagination();
    showPage(currentPage);
  }

  //Advanced Wizard
  document.addEventListener("DOMContentLoaded", function () {
    const totalSteps = 10;
    let currentStep = 1;

    const progressBar = document.getElementById("wizardProgress");
    const prevBtn = document.getElementById("prevBtn");
    const nextBtn = document.getElementById("nextBtn");

    function showStep(step) {
      // Hide all steps
      document.querySelectorAll("#wizardContent .tab-pane").forEach(el => el.classList.remove("show", "active"));
      // Show current step
      document.getElementById("wizardStep" + step).classList.add("show", "active");
      // Update progress
      let percent = (step / totalSteps) * 100;
      progressBar.style.width = percent + "%";
      progressBar.textContent = "Step " + step + " of " + totalSteps;
      // Enable/disable buttons
      prevBtn.disabled = step === 1;
      nextBtn.textContent = step === totalSteps ? "Finish" : "Next →";
    }

    prevBtn.addEventListener("click", () => {
      if (currentStep > 1) {
        currentStep--;
        showStep(currentStep);
      }
    });

    nextBtn.addEventListener("click", () => {
      if (currentStep < totalSteps) {
        currentStep++;
        showStep(currentStep);
      } else {
        alert("✅ All steps completed!");
      }
    });

    showStep(currentStep);
  });

});
document.querySelectorAll('.dropdown-toggle').forEach(toggle => {
  toggle.addEventListener('click', function (e) {
    e.preventDefault();

    // Close other dropdowns (optional)
    document.querySelectorAll('.dropdown').forEach(drop => {
      if (drop !== this.parentElement) {
        drop.classList.remove('active');
      }
    });

    // Toggle current dropdown
    this.parentElement.classList.toggle('active');
  });
});
const toggleBtn = document.getElementById('theme-toggle');

toggleBtn.addEventListener('click', () => {
  document.body.classList.toggle('dark-mode');

  // Button text change
  if (document.body.classList.contains('dark-mode')) {
    toggleBtn.textContent = "☀️";
  } else {
    toggleBtn.textContent = "🌙 ";
  }
});
