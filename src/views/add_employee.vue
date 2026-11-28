
<template>
  <div class="container mt-4 col-md-4 bg-body-secondary">
    <h2 class="text-center mb-3">เพิ่มข้อมูลพนักงาน</h2>

    <form @submit.prevent="addData">
      <div class="mb-2">
        <input
          v-model="employees.first_name"
          class="form-control"
          placeholder="ชื่อ"
          required
        />
      </div>

      <div class="mb-2">
        <input
          v-model="employees.last_name"
          class="form-control"
          placeholder="นามสกุล"
          required
        />
      </div>

      <div class="mb-2">
        <input
          v-model="employees.address"
          class="form-control"
          placeholder="ที่อยู่"
          required
        />
      </div>

      <div class="mb-2">
        <input
          v-model="employees.phone"
          class="form-control"
          placeholder="เบอร์โทร"
          required
        />
      </div>

      <div class="mb-2">
        <input
          v-model="employees.username"
          class="form-control"
          placeholder="ชื่อผู้ใช้"
          required
        />
      </div>

      <div class="mb-2">
        <input
          type="password"
          v-model="employees.password"
          class="form-control"
          placeholder="รหัสผ่าน"
          required
        />
      </div>

      <div class="text-center mt-4">
        <button type="submit" class="btn btn-primary mb-4">
          บันทึก
        </button>

        &nbsp;

        <button
          type="button"
          @click="resetForm"
          class="btn btn-secondary mb-4"
        >
          ยกเลิก
        </button>
      </div>
    </form>

    <div v-if="message" class="alert alert-info mt-3">
      {{ message }}
    </div>
  </div>
</template>

<script>
export default {
  data() {
    return {
      employees: {
        first_name: "",
        last_name: "",
        address: "",
        phone: "",
        image: "default.png",
        username: "",
        password: ""
      },
      message: ""
    };
  },

  methods: {
    async addData() {
      try {
        const res = await fetch(
          "http://localhost/final_68710279/php_api/add_employee.php",
          {
            method: "POST",
            headers: {
              "Content-Type": "application/json"
            },
            body: JSON.stringify(this.employees)
          }
        );

        const data = await res.json();

        this.message = data.message;

        if (data.success) {
          this.resetForm();
        }

      } catch (err) {
        this.message = "เกิดข้อผิดพลาด: " + err.message;
      }
    },

    resetForm() {
      this.employees = {
        first_name: "",
        last_name: "",
        address: "",
        phone: "",
        image: "default.png",
        username: "",
        password: ""
      };

      this.message = "";
    }
  }
};
</script>
