<template>
  <div class="pa-2">
    <!-- Title / Subtitle -->
    <div class="row">
      <div class="col-12 col-md-6 col-sm-12 d-flex">
        <h4>Add Main Cover Image</h4>
        <span class="mt-1 ms-2">(Max 3 Cover Images Can Be Loaded)</span>
      </div>
    </div>

    <!-- Snackbar for success / error messages -->
    <v-snackbar v-model="snackbar" :timeout="timeout">
      {{ text }}
      <template v-slot:action="{ attrs }">
        <v-btn color="blue" v-bind="attrs" text @click="snackbar = false">
          Close
        </v-btn>
      </template>
    </v-snackbar>

    <!-- Upload Form -->
    <v-form ref="form" v-model="valid" lazy-validation>
      <v-row>
        <v-col cols="12" md="12" class="py-0">
          <v-file-input
            small-chips
            v-model="files"
            accept="image/*"
            :rules="coverimageRules"
            @change="addFiles"
            required
            show-size
            label="Upload Image"
          
          ></v-file-input>
        </v-col>
      </v-row>

      <!-- Reseller Upload Button -->
      <v-btn
        class="my-4 ms-4"
        color="error"
        v-if="userdata.id != null"
        :disabled="!valid || loading"
        @click="addcoverImagebyreseller"
      >
        <template v-if="loading">
          <v-progress-circular
            indeterminate
            color="white"
            size="20"
            class="me-2"
          ></v-progress-circular>
          Uploading…
        </template>
        <template v-else>
          ADD IMAGE
        </template>
      </v-btn>

      <!-- Non-Reseller Upload Button -->
      <v-btn
        class="my-4 ms-4"
        color="error"
        v-else
        :disabled="!valid || loading"
        @click="addcoverImage"
      >
        <template v-if="loading">
          <v-progress-circular
            indeterminate
            color="white"
            size="20"
            class="me-2"
          ></v-progress-circular>
          Uploading…
        </template>
        <template v-else>
          ADD IMAGE
        </template>
      </v-btn>

      <!-- Progress Bar (visible only while loading) -->
      <v-col cols="12" md="6" v-if="loading">
        <v-progress-linear
          :value="uploadProgress"
          height="8"
          color="primary"
          rounded
          striped
        ></v-progress-linear>
        <div class="text-center caption mt-1">
          {{ uploadProgress }}%
        </div>
      </v-col>
    </v-form>

    <!-- List of Cover Images -->
    <div class="py-4">
      <h4>Cover Images List</h4>
    </div>
    <div>
      <v-data-table
        :headers="headers"
        :items="coverimage"
        hide-default-footer
        class="elevation-2"
      >
        <!-- Show thumbnail for each image -->
        <template v-slot:[`item.image_url`]="{ item }">
          <img
            :src="url + item.image_url"
            style="width: 150px; height: 100px"
            class="py-2"
          />
        </template>

        <!-- Top slot: edit/delete dialogs -->
        <template v-slot:top>
          <!-- EDIT DIALOG -->
          <v-dialog v-model="dialog" max-width="500px">
            <v-card>
              <v-card-title>
                <span class="text-h5">{{ formTitle }}</span>
              </v-card-title>
              <v-card-text>
                <v-container>
                  <v-row>
                    <v-col cols="12" sm="6" md="12">
                      <v-text-field
                        v-model="editedItem.image_title"
                        label="Title"
                        dense
                      ></v-text-field>
                    </v-col>
                    <v-col cols="12" sm="6" md="12">
                      <v-textarea
                        rows="3"
                        row-height="30"
                        dense
                        v-model="editedItem.image_description"
                        label="Description"
                      ></v-textarea>
                    </v-col>
                    <v-col cols="12" sm="6" md="12">
                      <v-file-input
                        v-model="editedItem.image_file"
                        accept="image/*"
                        label="Update Cover Image"
                        show-size
                        dense
                      ></v-file-input>
                    </v-col>
                       <v-col cols="12" md="6" v-if="editLoading">
              <v-progress-linear
                :value="editUploadProgress"
                height="6"
                color="primary"
                striped
                rounded
              ></v-progress-linear>
              <div class="text-center caption mt-1">
                {{ editUploadProgress }}%
              </div>
                      </v-col>
                  </v-row>
                </v-container>
              </v-card-text>
              <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="error" text @click="close">
                  Cancel
                </v-btn>
                <v-btn
                  color="error"
                  text
                  v-if="userdata.id != null"
                  @click="editcoverImagebyreseller"
                >
                  Update
                </v-btn>
                <v-btn color="error" v-else text @click="editcoverImage">
                  Update
                </v-btn>
              </v-card-actions>
            </v-card>
          </v-dialog>

          <!-- DELETE CONFIRMATION DIALOG -->
          <v-dialog v-model="dialogDelete" max-width="500px">
            <v-card>
              <v-card-title class="text-h5">
                Are you sure you want to delete this item?
              </v-card-title>
              <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn class="cred" text @click="closeDelete">Cancel</v-btn>
                <v-btn
                  class="cred"
                  v-if="userdata.id != null"
                  text
                  @click="deleteCoverimagebyreseller"
                >
                  Delete
                </v-btn>
                <v-btn class="cred" v-else text @click="deleteCoverimage">
                  Delete
                </v-btn>
                <v-spacer></v-spacer>
              </v-card-actions>
            </v-card>
          </v-dialog>
        </template>

        <!-- Actions column (edit/delete icons) -->
        <template v-slot:[`item.action`]="{ item }">
          <v-icon small class="mr-2" @click="editItem(item)">
            mdi-pencil
          </v-icon>
          <v-icon small @click="deleteItem(item)">mdi-delete</v-icon>
        </template>

        <!-- Active column (optional “check” icon) -->
        <template v-slot:[`item.active`]="{ item }">
          <v-icon small class="mr-2" @click="editItem(item)">
            mdi-check
          </v-icon>
        </template>
      </v-data-table>
    </div>
  </div>
</template>

<script>
import axios from "axios";

export default {
  name: "BussinessCover",

  data: () => ({
    // ========== Progress & Loading ==========
    uploadProgress: 0,
    loading: false,
    editUploadProgress: 0,
    editLoading: false,

    // ========== Form State ==========
    valid: false,
    files: [], // will always be an array, thanks to `multiple`
    image_title: "",
    image_description: "",
    image_type: 1,
    coverimageRules: [
      (v) => !!v || "Cover image is required.",
      (v) =>
        (Array.isArray(v) ? v.length <= 3 : true) ||
        "You can upload a maximum of 3 images.",
    ],

    // ========== User & App State ==========
    userdata: [],
    snackbar: false,
    text: "",
    timeout: -1,

    // ========== Data Table ==========
    url: "https://bizlx.com/public/storage",
    headers: [
      { text: "Image", value: "image_url", sortable: false },
      { text: "Title", value: "image_title", sortable: false },
      { text: "Description", value: "image_description", sortable: false },
      { text: "Actions", align: "end", value: "action", sortable: false },
    ],
    coverimage: [],

    // ========== Edit / Delete Dialogs ==========
    dialog: false,
    dialogDelete: false,
    editedIndex: -1,
    editedItem: {
      id: null,
      image_file: "",
      image_title: "",
      image_description: "",
    },
  }),

  mounted() {
    // Load initial data
   this.userdata = this.user_id();
 this.getBusinessname();

    if (this.userdata.id != null) {
      this.getCoverimagesbyreseller();
    } else {
      this.getCoverimages();
    }
  },

  computed: {
    formTitle() {
      return this.editedIndex === -1
        ? ""
        : "Edit Cover Image Title & Description";
    },
  },

  methods: {
    // =========================
    // Utility: Get user data
    // =========================
    user_id() {
      const uid = localStorage.getItem("userData");
      try {
        return JSON.parse(uid); // parse if it’s a JSON string
      } catch (e) {
        return this.$store.state.userId; // fallback to Vuex
      }
    },

    // =========================
    // (Optional) FileReader for preview
    // =========================
    addFiles() {
      // If you want to show a temporary preview,
      // ensure this.files is always an array:
      const fileArray = Array.isArray(this.files)
        ? this.files
        : [this.files];

      fileArray.forEach((fileObj, index) => {
        this.readers = this.readers || [];
        this.readers[index] = new FileReader();
        this.readers[index].onloadend = () => {
          const fileData = this.readers[index].result;
          const imgRef = this.$refs.file
            ? this.$refs.file[index]
            : null;
          if (imgRef) {
            imgRef.src = fileData;
          }
        };
        this.readers[index].readAsDataURL(fileObj);
      });
    },

    // =========================
    // Fetch All Non-Reseller Cover Images
    // =========================
    getCoverimages() {
      axios
        .get("/api/cover/image")
        .then((resp) => {
          this.coverimage = resp.data.cover_image;
        })
        .catch((err) => {
          console.error("Error fetching cover images:", err);
        });
    },

    // =========================
    // Fetch Business Name/City to auto-fill fields
    // =========================
getBusinessname() {
   axios.post("/api/get/business/namecity", {
     userId: this.userdata.id      // ← top‑level field in the POST body
   })
    .then((resp) => {
      const bd = resp.data.businessdata;
      this.image_title       = `${bd.business_name} ${bd.city_name} Best Deals in ${bd.city_name}`;
      this.image_description = `${bd.business_name} ${bd.city_name} offers the latest deals, sales, and jobs for staff on Bizlx`;
    })
    .catch((err) => {
      console.error("Error fetching business name/city:", err);
    });
},


    // =========================
    // Fetch Reseller’s Cover Images
    // =========================
    getCoverimagesbyreseller() {
      axios
        .post("/api/reseller/cover/image", { userId: this.userdata.id })
        .then((resp) => {
          this.coverimage = resp.data.cover_image;
        })
        .catch((err) => {
          console.error(
            "Error fetching reseller cover images:",
            err
          );
        });
    },

    // ====================================================
    // Upload for Non-Reseller (addcoverImage)
    // ====================================================
    addcoverImage() {
      // Ensure we have at least one file
      if (!this.files || this.files.length === 0) {
        this.snackbar = true;
        this.timeout = 3000;
        this.text = "Please select at least one image.";
        return;
      }

      this.loading = true;
      this.uploadProgress = 0;

      // Build FormData
      const formData = new FormData();
      formData.append("image_title", this.image_title);
      formData.append("image_description", this.image_description);
      formData.append("image_type", this.image_type);

      // Always treat this.files as an array
      const fileArray = Array.isArray(this.files)
        ? this.files
        : [this.files];

      fileArray.forEach((fileObj) => {
        formData.append("image_url", fileObj);
      });

      // Axios config with onUploadProgress
      const config = {
        headers: { "Content-Type": "multipart/form-data" },
        onUploadProgress: (progressEvent) => {
          // Log in console to verify loaded/total
          console.log(
            "ProgressEvent (non-reseller): loaded=" +
              progressEvent.loaded +
              ", total=" +
              progressEvent.total
          );
          if (progressEvent.total > 0) {
            this.uploadProgress = Math.round(
              (progressEvent.loaded * 100) / progressEvent.total
            );
          } else {
            this.uploadProgress = 0;
          }
        },
      };

      // Send POST request
      axios
        .post("/api/add/business/cover_images", formData, config)
        .then((resp) => {
          this.snackbar = true;
          this.timeout = 3000;
          this.text = resp.data.message;

          // Refresh list & reset form
          this.getCoverimages();
        this.image_title = "";
this.image_description = "";
this.files = null;

        })
        .catch((error) => {
          console.error("Non-reseller upload error:", error);
          const msg =
            error.response?.data?.error?.message ||
            "An error occurred during upload.";
          this.snackbar = true;
          this.timeout = 3000;
          this.text = msg;
        })
        .finally(() => {
          this.loading = false;
          this.uploadProgress = 0;
        });
    },

    // ====================================================
    // Upload for Reseller (addcoverImagebyreseller)
    // ====================================================
    addcoverImagebyreseller() {
      if (!this.files || this.files.length === 0) {
        this.snackbar = true;
        this.timeout = 3000;
        this.text = "Please select at least one image.";
        return;
      }

      this.loading = true;
      this.uploadProgress = 0;

      const formData = new FormData();
   formData.append("user_id", this.userdata.id);
 

      formData.append("image_title", this.image_title);
      formData.append("image_description", this.image_description);
      formData.append("image_type", this.image_type);

      const fileArray = Array.isArray(this.files)
        ? this.files
        : [this.files];

      fileArray.forEach((fileObj) => {
        formData.append("image_url", fileObj);
      });

      const config = {
        headers: { "Content-Type": "multipart/form-data" },
        onUploadProgress: (progressEvent) => {
          console.log(
            "ProgressEvent (reseller): loaded=" +
              progressEvent.loaded +
              ", total=" +
              progressEvent.total
          );
          if (progressEvent.total > 0) {
            this.uploadProgress = Math.round(
              (progressEvent.loaded * 100) / progressEvent.total
            );
          } else {
            this.uploadProgress = 0;
          }
        },
      };

      axios
        .post("/api/reseller/add/business/cover_images", formData, config)
        .then((resp) => {
          this.snackbar = true;
          this.timeout = 3000;
          this.text = resp.data.message;

          // Refresh list & reset form
          this.getCoverimagesbyreseller();
         this.image_title = "";
        this.image_description = "";
        this.files = null;

        })
        .catch((error) => {
          console.error("Reseller upload error:", error);
          const data = error.toJSON();
          if (data.status === 400) {
            const msg =
              error.response?.data?.error?.message ||
              "An error occurred during upload.";
            this.snackbar = true;
            this.timeout = 3000;
            this.text = msg;
          }
        })
        .finally(() => {
          this.loading = false;
          this.uploadProgress = 0;
        });
    },

    // =========================
    // Edit Cover Image (Non-Reseller)
    // =========================
   editcoverImage() {
      // 1) Start the “Edit” loading state
      this.editLoading = true;
      this.editUploadProgress = 0;

      // 2) Build FormData for edit
      const formData = new FormData();
      formData.append("id", this.editedItem.id);
      formData.append("title", this.editedItem.image_title);
      formData.append("description", this.editedItem.image_description);

      // If the user chose a new file, append it
      if (this.editedItem.image_file) {
        formData.append("image", this.editedItem.image_file);
      }

      // 3) Axios config with onUploadProgress
      const config = {
        headers: { "Content-Type": "multipart/form-data" },
        onUploadProgress: (progressEvent) => {
          if (progressEvent.total > 0) {
            this.editUploadProgress = Math.round(
              (progressEvent.loaded * 100) / progressEvent.total
            );
          } else {
            this.editUploadProgress = 0;
          }
        },
      };

      // 4) POST to update endpoint
      axios
        .post("/api/update/image", formData, config)
        .then((resp) => {
          this.snackbar = true;
          this.timeout = 3000;
          this.text = resp.data.message;

          // Refresh the list and close the dialog
          this.getCoverimages();
          this.dialog = false;
        })
        .catch((error) => {
          this.snackbar = true;
          this.timeout = 3000;
          this.text =
            error.response?.data?.error?.message || "An error occurred";
        })
        .finally(() => {
          // 5) Reset “Edit” loading/progress state
          this.editLoading = false;
          this.editUploadProgress = 0;
        });
    },

    // ===========================
    // Edit Cover Image (Reseller)
    // ===========================
    editcoverImagebyreseller() {
      this.editLoading = true;
      this.editUploadProgress = 0;

      const formData = new FormData();
      formData.append("userId", this.userdata.id);
      formData.append("id", this.editedItem.id);
      formData.append("title", this.editedItem.image_title);
      formData.append("description", this.editedItem.image_description);

      if (this.editedItem.image_file) {
        formData.append("image", this.editedItem.image_file);
      }

      const config = {
        headers: { "Content-Type": "multipart/form-data" },
        onUploadProgress: (progressEvent) => {
          if (progressEvent.total > 0) {
            this.editUploadProgress = Math.round(
              (progressEvent.loaded * 100) / progressEvent.total
            );
          } else {
            this.editUploadProgress = 0;
          }
        },
      };

      axios
        .post("/api/update/image", formData, config)
        .then((resp) => {
          this.snackbar = true;
          this.timeout = 3000;
          this.text = resp.data.message;

          this.getCoverimagesbyreseller();
          this.dialog = false;
        })
        .catch((error) => {
          this.snackbar = true;
          this.timeout = 3000;
          this.text =
            error.response?.data?.error?.message || "An error occurred";
        })
        .finally(() => {
          this.editLoading = false;
          this.editUploadProgress = 0;
        });
    },

    // =========================
    // Delete Cover Image (Non-Reseller)
    // =========================
    deleteCoverimage() {
      const data = { id: this.editedItem.id };
      axios
        .post("/api/delete/image", data)
        .then((resp) => {
          this.snackbar = true;
          this.timeout = 3000;
          this.text = resp.data.message;
          this.dialogDelete = false;
          this.getCoverimages();
        })
        .catch((error) => {
          const d = error.toJSON();
          if (d.status === 400) {
            this.snackbar = true;
            this.timeout = 3000;
            this.text =
              error.response?.data?.error?.message || "An error occurred";
          }
        });
    },

    // =========================
    // Delete Cover Image (Reseller)
    // =========================
    deleteCoverimagebyreseller() {
      const data = {
        userId: this.userdata.id,
        id: this.editedItem.id,
      };
      axios
        .post("/api/delete/image", data)
        .then((resp) => {
          this.snackbar = true;
          this.timeout = 3000;
          this.text = resp.data.message;
          this.dialogDelete = false;
          this.getCoverimagesbyreseller();
        })
        .catch((error) => {
          const d = error.toJSON();
          if (d.status === 400) {
            this.snackbar = true;
            this.timeout = 3000;
            this.text =
              error.response?.data?.error?.message || "An error occurred";
          }
        });
    },

    // =========================
    // Open Edit Dialog
    // =========================
    editItem(item) {
      this.editedIndex = this.coverimage.indexOf(item);
      this.editedItem = Object.assign({}, item);
      this.dialog = true;
    },

    // =========================
    // Open Delete Confirmation
    // =========================
    deleteItem(item) {
      this.editedIndex = this.coverimage.indexOf(item);
      this.editedItem = Object.assign({}, item);
      this.dialogDelete = true;
    },

    // =========================
    // Close Edit Dialog
    // =========================
    close() {
      this.dialog = false;
      this.$nextTick(() => {
        this.editedItem = {
          id: null,
          image_file: "",
          image_title: "",
          image_description: "",
        };
        this.editedIndex = -1;
      });
    },

    // =========================
    // Close Delete Confirmation
    // =========================
    closeDelete() {
      this.dialogDelete = false;
      this.$nextTick(() => {
        this.editedItem = {
          id: null,
          image_file: "",
          image_title: "",
          image_description: "",
        };
        this.editedIndex = -1;
      });
    },
  },
};
</script>

<style scoped>
/* Lighten the background of the progress bar for better contrast */
.v-progress-linear {
  background-color: rgba(0, 0, 0, 0.05);
}
</style>
