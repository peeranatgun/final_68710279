
<template>
  <div class="container mt-4">
    <h2 class="mb-3">รายชื่อพนักงาน</h2>

    <!-- ปุ่มเพิ่มพนักงาน -->
    <div class="mb-3">
      <button class="btn btn-primary" @click="openAddModal">
        เพิ่มพนักงาน
        <i class="bi bi-plus-circle"></i>
      </button>
    </div>

    <!-- Loading -->
    <div v-if="loading" class="text-center">
      <p>กำลังโหลดข้อมูล...</p>
    </div>

    <!-- Error -->
    <div v-if="error" class="alert alert-danger">
      {{ error }}
    </div>

    <!-- ตารางข้อมูล -->
    <div class="table-responsive">
      <table class="table table-bordered table-striped">
        <thead class="table-primary">
          <tr>
            <th>ID</th>
            <th>ชื่อ</th>
            <th>นามสกุล</th>
            <th>ที่อยู่</th>
            <th>เบอร์โทร</th>
            <th>รูปภาพ</th>
            <th>ชื่อผู้ใช้</th>
            <th>แก้ไข/ลบ</th>
          </tr>
        </thead>

        <tbody>
          <tr
            v-for="employee in employees"
            :key="employee.emp_id"
          >
            <td>{{ employee.emp_id }}</td>
            <td>{{ employee.first_name }}</td>
            <td>{{ employee.last_name }}</td>
            <td>{{ employee.address }}</td>
            <td>{{ employee.phone }}</td>

            <td>
              <img
                v-if="employee.image"
                :src="imageUrl(employee.image)"
                width="70"
                height="70"
                class="rounded"
                style="object-fit: cover"
                alt="รูปพนักงาน"
              />

              <span v-else>ไม่มีรูปภาพ</span>
            </td>

            <td>{{ employee.username }}</td>

            <td>
              <button
                class="btn btn-warning btn-sm"
                @click="openEditModal(employee)"
              >
                แก้ไข
              </button>

              <button
                class="btn btn-danger btn-sm ms-2"
                @click="deleteEmployee(employee.emp_id)"
              >
                ลบ
              </button>
            </td>
          </tr>

          <tr v-if="!loading && employees.length === 0">
            <td colspan="8" class="text-center">
              ไม่พบข้อมูลพนักงาน
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Modal เพิ่ม / แก้ไขพนักงาน -->
    <div
      class="modal fade"
      id="employeeModal"
      tabindex="-1"
      aria-hidden="true"
    >
      <div class="modal-dialog">
        <div class="modal-content">

          <!-- Header -->
          <div class="modal-header">
            <h5 class="modal-title">
              {{
                isEditMode
                  ? "แก้ไขข้อมูลพนักงาน"
                  : "เพิ่มพนักงานใหม่"
              }}
            </h5>

            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
              aria-label="Close"
            ></button>
          </div>

          <!-- Body -->
          <div class="modal-body">

            <form @submit.prevent="saveEmployee">

              <div class="mb-3">
                <label class="form-label">ชื่อ</label>
                <input
                  v-model="editEmployee.first_name"
                  type="text"
                  class="form-control"
                  required
                />
              </div>

              <div class="mb-3">
                <label class="form-label">นามสกุล</label>
                <input
                  v-model="editEmployee.last_name"
                  type="text"
                  class="form-control"
                  required
                />
              </div>

              <div class="mb-3">
                <label class="form-label">ที่อยู่</label>
                <input
                  v-model="editEmployee.address"
                  type="text"
                  class="form-control"
                  required
                />
              </div>

              <div class="mb-3">
                <label class="form-label">เบอร์โทร</label>
                <input
                  v-model="editEmployee.phone"
                  type="text"
                  class="form-control"
                  required
                />
              </div>

              <div class="mb-3">
                <label class="form-label">ชื่อผู้ใช้</label>
                <input
                  v-model="editEmployee.username"
                  type="text"
                  class="form-control"
                  required
                />
              </div>

              <div class="mb-3">
                <label class="form-label">รหัสผ่าน</label>

                <input
                  v-model="editEmployee.password"
                  type="password"
                  class="form-control"
                  :required="!isEditMode"
                  :placeholder="
                    isEditMode
                      ? 'เว้นว่างไว้หากไม่ต้องการเปลี่ยนรหัสผ่าน'
                      : 'กรอกรหัสผ่าน'
                  "
                />
              </div>

              <!-- รูปภาพ -->
              <div class="mb-3">
                <label class="form-label">รูปภาพ</label>

                <input
                  type="file"
                  class="form-control"
                  accept="image/jpeg,image/png,image/gif,image/webp"
                  @change="handleFileUpload"
                  :required="!isEditMode"
                />

                <!-- แสดงรูปเดิม -->
                <div
                  v-if="isEditMode && editEmployee.image"
                  class="mt-3"
                >
                  <p>รูปภาพปัจจุบัน:</p>

                  <img
                    :src="imageUrl(editEmployee.image)"
                    width="120"
                    height="120"
                    class="rounded border"
                    style="object-fit: cover"
                    alt="รูปเดิม"
                  />
                </div>

                <!-- แสดงรูปใหม่ที่เลือก -->
                <div v-if="previewImage" class="mt-3">
                  <p>รูปภาพใหม่:</p>

                  <img
                    :src="previewImage"
                    width="120"
                    height="120"
                    class="rounded border"
                    style="object-fit: cover"
                    alt="รูปใหม่"
                  />
                </div>
              </div>

              <!-- Footer -->
              <div class="d-flex justify-content-end gap-2">

                <button
                  type="button"
                  class="btn btn-secondary"
                  data-bs-dismiss="modal"
                >
                  ยกเลิก
                </button>

                <button
                  type="submit"
                  class="btn btn-success"
                  :disabled="saving"
                >
                  {{
                    saving
                      ? "กำลังบันทึก..."
                      : isEditMode
                      ? "บันทึกการแก้ไข"
                      : "เพิ่มพนักงาน"
                  }}
                </button>

              </div>

            </form>

          </div>
        </div>
      </div>
    </div>

  </div>
</template>

<script>
import { ref, onMounted, onBeforeUnmount } from "vue";
import * as bootstrap from "bootstrap";

const API_URL = "http://localhost/final_68710279/php_api/employee_crud.php";

const IMAGE_URL ="http://localhost/final_68710279/php_api/uploads/";

export default {
  name: "EmployeeList",

  setup() {
    // ตัวแปรข้อมูล
    const employees = ref([]);
    const loading = ref(false);
    const saving = ref(false);
    const error = ref(null);

    // ข้อมูลพนักงานที่เพิ่มหรือแก้ไข
    const editEmployee = ref({});

    // สถานะเพิ่ม / แก้ไข
    const isEditMode = ref(false);

    // ไฟล์รูปภาพ
    const selectedFile = ref(null);

    // รูปภาพตัวอย่าง
    const previewImage = ref(null);

    // Modal
    let editModal = null;
    let modalElement = null;

    // แสดง URL รูปภาพ
    const imageUrl = (image) => {
      if (!image) return "";

      return IMAGE_URL + encodeURIComponent(image);
    };

    // โหลดข้อมูลพนักงาน
    const fetchEmployees = async () => {
      loading.value = true;
      error.value = null;

      try {
        const response = await fetch(API_URL);

        if (!response.ok) {
          throw new Error("HTTP Error: " + response.status);
        }

        const result = await response.json();

        if (result.success) {
          employees.value = Array.isArray(result.data)
            ? result.data
            : [];
        } else {
          throw new Error(
            result.message || "ไม่สามารถโหลดข้อมูลได้"
          );
        }

      } catch (err) {
        error.value = "โหลดข้อมูลไม่สำเร็จ: " + err.message;

      } finally {
        loading.value = false;
      }
    };

    // เลือกรูปภาพ
    const handleFileUpload = (event) => {
      const file = event.target.files[0];

      selectedFile.value = file || null;

      if (previewImage.value) {
        URL.revokeObjectURL(previewImage.value);
        previewImage.value = null;
      }

      if (file) {
        previewImage.value = URL.createObjectURL(file);
      }
    };

    // ล้างรูปภาพตัวอย่าง
    const clearSelectedImage = () => {
      if (previewImage.value) {
        URL.revokeObjectURL(previewImage.value);
      }

      previewImage.value = null;
      selectedFile.value = null;
    };

    // เปิด Modal เพิ่มพนักงาน
    const openAddModal = () => {
      isEditMode.value = false;

      clearSelectedImage();

      editEmployee.value = {
        emp_id: "",
        first_name: "",
        last_name: "",
        address: "",
        phone: "",
        username: "",
        password: "",
        image: "",
      };

      editModal?.show();
    };

    // เปิด Modal แก้ไขพนักงาน
    const openEditModal = (employee) => {
      isEditMode.value = true;

      clearSelectedImage();

      editEmployee.value = {
        emp_id: employee.emp_id,
        first_name: employee.first_name || "",
        last_name: employee.last_name || "",
        address: employee.address || "",
        phone: employee.phone || "",
        username: employee.username || "",
        password: "",
        image: employee.image || "",
      };

      editModal?.show();
    };

    // เพิ่ม / แก้ไขพนักงาน
    const saveEmployee = async () => {
      if (saving.value) return;

      saving.value = true;

      try {
        const formData = new FormData();

        // ส่งข้อมูลพนักงาน
        Object.keys(editEmployee.value).forEach((key) => {
          if (key !== "image") {
            formData.append(
              key,
              editEmployee.value[key] ?? ""
            );
          }
        });

        // ส่งไฟล์รูปภาพ
        if (selectedFile.value) {
          formData.append("image", selectedFile.value);
        }

        const response = await fetch(API_URL, {
          method: "POST",
          body: formData,
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
          throw new Error(
            result.message || "บันทึกข้อมูลไม่สำเร็จ"
          );
        }

        alert(result.message);

        clearSelectedImage();

        editModal?.hide();

        await fetchEmployees();

      } catch (err) {
        alert("เกิดข้อผิดพลาด: " + err.message);

      } finally {
        saving.value = false;
      }
    };

    // ลบพนักงาน
    const deleteEmployee = async (id) => {
      if (!confirm("คุณต้องการลบข้อมูลพนักงานนี้ใช่หรือไม่?")) {
        return;
      }

      try {
        const response = await fetch(API_URL, {
          method: "DELETE",
          headers: {
            "Content-Type": "application/json",
          },
          body: JSON.stringify({
            emp_id: id,
          }),
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
          throw new Error(
            result.message || "ลบข้อมูลไม่สำเร็จ"
          );
        }

        alert(result.message);

        await fetchEmployees();

      } catch (err) {
        alert("เกิดข้อผิดพลาด: " + err.message);
      }
    };

    // เริ่มต้น Component
    onMounted(() => {
      modalElement = document.getElementById("employeeModal");

      if (modalElement) {
        editModal = new bootstrap.Modal(modalElement);
      }

      fetchEmployees();
    });

    // ทำความสะอาดก่อนออกจากหน้า
    onBeforeUnmount(() => {
      clearSelectedImage();

      if (editModal) {
        editModal.dispose();
        editModal = null;
      }
    });

    return {
      employees,
      loading,
      saving,
      error,
      editEmployee,
      isEditMode,
      selectedFile,
      previewImage,
      imageUrl,
      handleFileUpload,
      openAddModal,
      openEditModal,
      saveEmployee,
      deleteEmployee,
    };
  },
};
</script>
