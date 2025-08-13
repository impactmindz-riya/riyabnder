<template>
    <div class="pa-2">
      <div class="row">
        <div class="col-12 col-md-6 col-sm-12 d-flex">
          <h4>Add Main Cover Image</h4> <span class="mt-1 ms-2">(Max 3 Cover Images Can Be Loaded)</span>
        </div>
      </div>
          <v-snackbar v-model="snackbar" :timeout="timeout">
      {{ text }}
      <template v-slot:action="{ attrs }">
        <v-btn color="blue" v-bind="attrs" text @click="snackbar = false">
          Close
        </v-btn>
      </template>
    </v-snackbar>

  
      <v-form ref="form" v-model="valid" lazy-validation>
            <v-row>
              <v-col cols="12" md="12" class="py-0">
                <v-file-input small-chips v-model="files" accept="image/*" 
                :rules="coverimageRules" @change="addFiles" required show-size label="Upload Image"></v-file-input>
              </v-col>

              
            </v-row>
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
          
      <div class="py-4">
        <h4>Cover Images List</h4>
      </div>
      <div class="">
        <v-data-table  :headers="headers" :items="coverimage" hide-default-footer class="elevation-2">
          <template v-slot:[`item.image_url`]="{ item }">
            <img :src=url+(item.image_url) style="width: 150px; height: 100px" class="py-2"/>
          </template>
          <template v-slot:top>
            <v-dialog v-model="dialog" max-width="500px">
              <v-card>
                <v-card-title>
                  <span class="text-h5">{{ formTitle }}</span>
                </v-card-title>
                <v-card-text>
                  <v-container>
                    <v-row>
                      <v-col cols="12" sm="6" md="12">
                        <v-text-field v-model="editedItem.image_title" label="Title" dense></v-text-field>
                      </v-col>
                      <v-col cols="12" sm="6" md="12">
                        <v-textarea rows="3" row-height="30" dense v-model="editedItem.image_description" label="Description"></v-textarea>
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
                  <v-btn class="error" text @click="close">
                    CANCEL
                  </v-btn>
                  <v-btn class="success" text v-if="userdata.id != null" @click="editcoverImagebyreseller">
                    UPDATE
                  </v-btn>
                  <v-btn class="success" v-else text @click="editcoverImagebyreseller">
                    UPDATE
                  </v-btn>
                </v-card-actions>
              </v-card>
            </v-dialog>
            <v-dialog v-model="dialogDelete" max-width="500px">
              <v-card>
                <v-card-title class="text-h5">Are you sure you want to delete this
                  item?</v-card-title>
                <v-card-actions>
                  <v-spacer></v-spacer>
                  <v-btn class="error" text @click="closeDelete">Cancel</v-btn>
                  <v-btn class="error" v-if="userdata.id != null" text @click="deleteCoverimagebyreseller">Delete</v-btn>
                  <v-btn class="error" v-else text @click="deleteCoverimagebyreseller">Delete</v-btn>
                  <v-spacer></v-spacer>
                </v-card-actions>
              </v-card>
            </v-dialog>
          </template>
          <template v-slot:[`item.action`]="{ item }">
            <v-icon small class="mr-2" @click="editItem(item)">
              mdi-pencil
            </v-icon>
            <v-icon small @click="deleteItem(item)"> mdi-delete </v-icon>
          </template>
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
    name: 'ResellerCover',
    components: {},
    data: () => ({
      uploadProgress: 0,
      loading: false,
      editUploadProgress: 0,
      editLoading: false,
      dialogDelete: false,
      dialog: false,
      singleSelect: false,
      image_type: 1,
      selected: [],
      userdata: [],
      snackbar: false,
      valid: false,
      text: '',
      timeout: -1,
      files: [],
      image_title: '',
      image_description: '',
      url:'https://bizlx.com/public/storage',
      // url:'http://127.0.0.1:8000',
      headers: [
        { text: "Image",  value: "image_url", sortable: false },
        { text: "Title", value: "image_title", sortable: false },
        { text: "Description", value: "image_description", sortable: false },
        { text: "Actions", align: 'end', value: "action", sortable: false },
      ],
      coverimage: [],
      editedIndex: -1,
      editedItem: {
        id: null,
        image_file: "",
        image_title: "",
        image_description: "",
      },
      coverimageRules: [
        v => !!v || 'Cover image is required.',
      ],
    }),
    mounted() {
  // 1) load the user ID
  this.userdata = this.user_id();
  // 2) then fetch business name
  this.getBusinessname();
  // optional: only do addFiles when user interacts, not on mount
  // this.addFiles();
      if(this.userdata.id != null){
        this.getCoverimagesbyreseller();
      }else{
        this.getCoverimages();
      }
    },
    computed:{
      formTitle() {
        return this.editedIndex === -1 ? '' : 'Edit Cover Image Title & Description'
      },
    },
  
    methods: {
      user_id() {
        const uid = localStorage.getItem('userId');
      try {
          return JSON.parse(uid); // Parse JSON if it's a string
      } catch (e) {
        return this.$store.state.userId;
      }
      },
      addFiles(){
        this.files.forEach((file, f) => {
          this.readers[f] = new FileReader();
          this.readers[f].onloadend = () => {
            let fileData = this.readers[f].result
            let imgRef = this.$refs.file[f]
            imgRef.src = fileData
            // send to server here...
          }
          this.readers[f].readAsDataURL(this.files[f]);
        })
      },
    //   getBusinessname() {
    //   axios.get('/api/get/business/namecity')
    //       .then((resp)=>{
    //         this.image_title = resp.data.businessdata.business_name + ' ' + resp.data.businessdata.city_name + ' ' + 'Best Deals in' + ' ' + resp.data.businessdata.city_name;
    //         this.image_description = resp.data.businessdata.business_name + ' ' + resp.data.businessdata.city_name + ' ' + ' offers the latest deals, sales, and jobs for staff on Bizlx';
    //       })
    // },


     getBusinessname() {
   axios.post('/api/get/business/namecity', {
     userId: this.userdata.id
   })
   .then(resp => {
     const bd = resp.data.businessdata;
     this.image_title       = `${bd.business_name} ${bd.city_name} Best Deals in ${bd.city_name}`;
     this.image_description = `${bd.business_name} ${bd.city_name} offers the latest deals, sales, and jobs for staff on Bizlx`;
   })
   .catch(err => {
     console.error("Error fetching business name/city:", err);
   });
},
      getCoverimagesbyreseller() {
        axios.post('/api/reseller/cover/image',{userId:this.userdata.id})
            .then((resp)=>{
              this.coverimage = resp.data.cover_image;
            })
      },
   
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
  formData.append("userId", this.userdata.id);
  formData.append("image_title", this.image_title);
  formData.append("image_description", this.image_description);
  formData.append("image_type", this.image_type);

  const fileArray = Array.isArray(this.files) ? this.files : [this.files];
  fileArray.forEach((fileObj) => {
    formData.append("image_url", fileObj);
  });

  const config = {
    headers: { "Content-Type": "multipart/form-data" },
    onUploadProgress: (progressEvent) => {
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
      this.getCoverimagesbyreseller();
      this.image_title = "";
      this.image_description = "";
      this.files = null;
    })
    .catch((error) => {
      var data = error.toJSON();
      if (data.status == 400) {
        this.snackbar = true;
        this.timeout = 3000;
        this.text = error.response?.data?.error?.message || "An error occurred during upload.";
      }
    })
    .finally(() => {
      this.loading = false;
      this.uploadProgress = 0;
    });
},
    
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
      var data = error.toJSON();
      if (data.status == 401) {
        this.snackbar = true;
        this.timeout = 3000;
        this.text = error.response?.data?.error?.message || "An error occurred";
      }
    })
    .finally(() => {
      this.editLoading = false;
      this.editUploadProgress = 0;
    });
},
      deleteCoverimagebyreseller(){
        let data = {
          userId:this.userdata.id,
          id: this.editedItem.id,
        };
    
        axios.post('/api/delete/image',data)
            .then((resp) =>{
              this.snackbar = true;
              this.timeout = 3000;
              this.text = resp.data.message;
              this.dialogDelete = false;
              this.getCoverimagesbyreseller();
            })
            .catch(error => {
              // Handle the error
              var data = error.toJSON();
              if(data.status == 400){
                this.snackbar = true;
                this.timeout = 3000;
                this.text = error.data.error.message;
              }
            });
      },
      editItem(item) {
        this.editedIndex = this.coverimage.indexOf(item);
        this.editedItem = Object.assign({}, item);
        this.dialog = true;
      },
  
      deleteItem(item) {
        this.editedIndex = this.coverimage.indexOf(item);
        this.editedItem = Object.assign({}, item);
        this.dialogDelete = true;
      },
  
     close() {
  this.dialog = false;
  this.$nextTick(() => {
    this.editedItem = Object.assign({}, this.defaultItem);
    this.editedIndex = -1;
  });
},

closeDelete() {
  this.dialogDelete = false;
  this.$nextTick(() => {
    this.editedItem = Object.assign({}, this.defaultItem);
    this.editedIndex = -1;
  });
},
    },
  }
  </script>
