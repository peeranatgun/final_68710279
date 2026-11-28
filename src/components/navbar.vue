<template>
  <!-- ================= Navigation Bar ================= -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <!-- ชื่อเว็บไซต์ -->
      <a class="navbar-brand fw-bold" href="/"> lab shop </a>

      <!-- ปุ่มเมนูมือถือ -->
      <button
        class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarNav"
      >
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- รายการเมนู -->
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <!-- Home: แสดงทุกสถานะ -->
          <li class="nav-item">
            <a class="nav-link" href="/">Product</a>
          </li>

           <!-- ยังไม่ Login -->
          <li class="nav-item" v-if="isLoggedIn">
            <a class="nav-link" href="/employee"> Employee </a>
          </li>

          <!-- Login แล้ว -->
          <li class="nav-item" v-if="isLoggedIn">
            <a class="nav-link" href="/employee_crud"> Employee CRUD </a>
          </li>
          <li class="nav-item" v-if="isLoggedIn">
            <a class="nav-link" href="/add_employee"> register </a>
          </li>

           <!-- ================= Register ================= -->
          <!-- แสดงเฉพาะเมื่อยังไม่ Login -->
          <li class="nav-item dropdown" v-if="!isLoggedIn">
            <a
              class="nav-link dropdown-toggle"
              href="#"
              role="button"
              data-bs-toggle="dropdown"
            >
              Register
            </a>

            <ul class="dropdown-menu">
              <li>
                <a class="dropdown-item" v-if="isLoggedIn" href="/add_employee"> Register </a>
              </li>

              <li>
                <a class="dropdown-item" href="/login"> Login </a>
              </li>
            </ul>
          </li>
        </ul>
        <!-- ================= User Information ================= -->
        <!-- แสดงเฉพาะเมื่อ Login แล้ว -->
        <div
          class="d-flex align-items-center ms-lg-3 mt-2 mt-lg-0"
          v-if="isLoggedIn"
        >
          <span class="text-white me-3">
            <i class="bi bi-person-circle"></i>
            {{ userName }}
          </span>

          <button @click="logout" class="btn btn-danger btn-sm">
            <i class="bi bi-box-arrow-right"></i>
            Logout
          </button>
        </div>
      </div>
    </div>
  </nav>
</template>
<script>
export default {
  name: "Navbar",

  data() {
    return {
      // สถานะ Login
      isLoggedIn: false,

      // ชื่อผู้ใช้งาน
      userName: "",
    };
  },

  // ทำงานเมื่อ Component ถูกสร้าง
  mounted() {
    this.checkLogin();
  },

  methods: {
    // ตรวจสอบสถานะ Login
    checkLogin() {
      this.isLoggedIn = localStorage.getItem("adminLogin") === "true";

      if (this.isLoggedIn) {
        try {
          // อ่านข้อมูลผู้ใช้
          const userData = localStorage.getItem("user");

          const user = userData ? JSON.parse(userData) : null;

          // กำหนดชื่อผู้ใช้
          this.userName = user?.name || user?.username || "Admin";
        } catch (error) {
          this.userName = "Admin";
        }
      } else {
        this.userName = "";
      }
    },

    // ออกจากระบบ
    logout() {
      // ลบข้อมูล Login
      localStorage.removeItem("adminLogin");
      localStorage.removeItem("user");

      // รีเซ็ตสถานะ
      this.isLoggedIn = false;
      this.userName = "";

      // กลับหน้า Login
      this.$router.push("/login");
    },
  },

  // ตรวจสอบสถานะใหม่เมื่อเปลี่ยนหน้า
  watch: {
    $route() {
      this.checkLogin();
    },
  },
};
</script>
