<template>
    <div class="pa-2">
      <div class="row">
        <div class="col-12">
          <h4>Add Gallery Images</h4>
        </div>
      </div>
          <v-snackbar v-model="snackbar" :timeout="timeout">{{text}}
          <template v-slot:action="{ attrs }">
            <v-btn color="blue"  v-bind="attrs" text @click="snackbar = false">Close</v-btn>
          </template>
        </v-snackbar>
  
      <v-form ref="form" v-model="valid" lazy-validation>
            <v-row>
              <v-col cols="12" md="12" class="py-0">
                <v-file-input 
                  v-model="files" 
                  accept="image/*" 
                  :rules="galleryimageRules" 
                  @change="addFiles" 
                  show-size 
                  label="Upload Gallery Image"
                  multiple
                  small-chips
                ></v-file-input>
              </v-col>
              <v-col cols="12" md="12" class="py-0">
                <v-text-field v-model="image_title" label="Title"></v-text-field>
              </v-col>
              <v-col cols="12" md="12" class="py-0">
                <v-text-field type="number" v-model="price" label="Price"></v-text-field>
              </v-col>
                <v-col cols="12" md="12" class="py-0">
                  <v-textarea v-model="image_description" rows="3" row-height="20" label="Description" class="d-none"></v-textarea>
                </v-col>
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
            </v-row>
            <v-btn class="my-2 ms-4" color="error" v-if="userdata.id != null" :disabled="!valid" @click="addgalleryImagebyreseller">ADD IMAGE</v-btn>
            <v-btn class="my-2 ms-4" color="error" v-else :disabled="!valid" @click="addgalleryImagebyreseller">ADD IMAGE</v-btn>
      </v-form>
      <div class="py-4">
            <h4>Gallery Images List</h4>
          </div>
      <div class="justify-center">
        <v-data-table v-model="selected" :headers="headers" :items="galleryimage" hide-default-footer class="elevation-2">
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
                            <v-text-field type="number" v-model="editedItem.price" label="Price" dense></v-text-field>
                          </v-col>
                          <v-col cols="12" sm="6" md="12">
                            <v-textarea rows="3" row-height="30" v-model="editedItem.image_description" dense label="Description" class="d-none"></v-textarea>
                          </v-col>
                           <v-col cols="12" sm="6" md="12">
                          <v-file-input 
                            v-model="editedItem.new_image" 
                            accept="image/*" 
                            label="Upload New Image" 
                            show-size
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
                        Cancel
                      </v-btn>
                      <v-btn class="success" v-if="userdata.id != null" text @click="editgalleryImagebyreseller">
                        Update
                      </v-btn>
                      <v-btn class="success" text v-else @click="editgalleryImagebyreseller">
                        Update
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
                      <v-btn  class="error" v-if="userdata.id != null" text @click="deleteGalleryimagebyreseller">Delete</v-btn>
                      <v-btn  class="error" v-else text @click="deleteGalleryimagebyreseller">Delete</v-btn>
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
            </v-data-table>
          </div>
    </div>
  </template>
  <script>
  import axios from "axios";
  
  export default {
    name: 'ResellerGallery',
    components: {},
    data: () => ({
      uploadProgress: 0,
      loading: false,
      editUploadProgress: 0,
      editLoading: false,
      dialog: false,
      dialogDelete: false,
      singleSelect: false,
      selected: [],
      userdata: [],
      image_type: 0,
      snackbar: false,
      valid: false,
      text: '',
      timeout: -1,
      files: [],
      image_title: '',
      image_description: '',
      price: '',
      url:'https://bizlx.com/public/storage',
      // url: 'http://127.0.0.1:8000',
      headers: [
        {text: "Image", value: "image_url", sortable: false},
        {text: "Title", value: "image_title", sortable: false},
        {text: "Price", value: "price", sortable: false},
        // {text: "Description", value: "image_description", sortable: false },
        {text: "Actions", align: 'end', value: "action", sortable: false},
      ],
      galleryimage: [],
      editedIndex: -1,
      editedItem: {
        image_title: "",
        image_description: "",
        price: "",
         new_image: "",
      },
      defaultItem: {
        image_title: "",
        image_description: "",
        price: "",
        new_image: "",
      },
      readers: [],
      galleryimageRules: [
        v => {
          if (!v) return 'Gallery image is required.';
          if (Array.isArray(v) && v.length === 0) return 'Gallery image is required.';
          return true;
        },
      ],
    }),
    mounted() {
      this.user_id();
      this.userdata = this.user_id();
      if(this.userdata.id != null){
        this.getGalleryimagesbyreseller();
      }else{
        this.getGalleryimages();
      }
    },
    computed:{
      formTitle() {
        return this.editedIndex === -1 ? '' : 'Edit Gallery Image Title & Description'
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
        // This method is called when files are selected
        // We don't need to do anything special here for upload
        // The files will be handled directly in the upload method
        console.log('Files selected:', this.files);
      },

      getGalleryimages() {
        // This method is called when userdata.id is null
        // You can implement a different logic here if needed
        this.galleryimage = [];
      },
 
      getGalleryimagesbyreseller() {
        axios.post('/api/reseller/gallery/images',{userId:this.userdata.id})
            .then((resp) => {
              this.galleryimage = resp.data.gallery_images;
            })
            .catch(error => {
              console.error('Error fetching gallery images:', error);
              this.snackbar = true;
              this.timeout = 3000;
              this.text = 'Error loading gallery images';
            })
      },
  
      addgalleryImagebyreseller(){
        // Check if files are selected first
        if (!this.files || (Array.isArray(this.files) && this.files.length === 0)) {
          this.snackbar = true;
          this.timeout = 3000;
          this.text = 'Please select at least one image';
          return;
        }

        // Validate form
        if (!this.$refs.form.validate()) {
          this.snackbar = true;
          this.timeout = 3000;
          this.text = 'Please fill all required fields';
          return;
        }

        this.loading = true;
        this.uploadProgress = 0;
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
        
        let formData = new FormData();
        formData.append("userId", this.userdata.id);
        formData.append("image_title", this.image_title);
        formData.append("image_description", this.image_description);
        formData.append("image_type", this.image_type);
        formData.append("price", this.price);
        
        // Handle single file or multiple files
        if (Array.isArray(this.files)) {
          // Multiple files
          for (let i = 0; i < this.files.length; i++) {
            formData.append("image_url[]", this.files[i]);
          }
        } else {
          // Single file
          formData.append("image_url[]", this.files);
        }
        
        // Debug: Log the FormData contents
        console.log('FormData contents:');
        for (let pair of formData.entries()) {
          console.log(pair[0] + ': ' + pair[1]);
        }
        
        axios.post('/api/reseller/add/business/gallery_images', formData, config)
          .then((resp) =>{
            this.snackbar = true;
            this.timeout = 3000;
            this.text = resp.data.message;
            this.$refs.form.reset();
            this.files = [];
            this.image_title = '';
            this.image_description = '';
            this.price = '';
            this.getGalleryimagesbyreseller();
          })
          .catch(error => {
            console.error('Upload error:', error);
            var data = error.toJSON();
            if(data.status == 400){
              this.snackbar = true;
              this.timeout = 3000;
              this.text = error.data.error.message;
            } else {
              this.snackbar = true;
              this.timeout = 3000;
              this.text = 'Upload failed. Please try again.';
            }
          })
          .finally(() => {
            this.loading = false;
            this.uploadProgress = 0;
          });
      },

     editgalleryImagebyreseller(){
       // Validate required fields
       if (!this.editedItem.image_title || !this.editedItem.price) {
         this.snackbar = true;
         this.timeout = 3000;
         this.text = 'Please fill all required fields';
         return;
       }

       this.editLoading = true;
       this.editUploadProgress = 0;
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
       let formData = new FormData();
       formData.append("userId", this.userdata.id);
       formData.append("id", this.editedItem.id);
       formData.append("title", this.editedItem.image_title);
       formData.append("price", this.editedItem.price);
       formData.append("description", this.editedItem.image_description);
       if (this.editedItem.new_image) {
         formData.append('image', this.editedItem.new_image);
       }
       if (this.editedIndex > -1) {
         axios.post('/api/update/image', formData, config)
           .then((resp) =>{
             this.snackbar = true;
             this.timeout = 3000;
             this.text = resp.data.message;
             this.getGalleryimagesbyreseller();
             this.dialog = false;
           })
           .catch(error => {
             console.error('Edit upload error:', error);
             var data = error.toJSON();
             if(data.status == 401){
               this.snackbar = true;
               this.timeout = 3000;
               this.text = error.data.error.message;
             } else {
               this.snackbar = true;
               this.timeout = 3000;
               this.text = 'Update failed. Please try again.';
             }
           })
           .finally(() => {
             this.editLoading = false;
             this.editUploadProgress = 0;
           });
       }
     },
      deleteGalleryimagebyreseller(){
        let data = {
          id: this.editedItem.id,
          userId:this.userdata.id,
        };
        axios.post('/api/delete/image',data)
            .then((resp) =>{
              this.snackbar = true;
              this.timeout = 3000;
              this.text = resp.data.message;
              this.dialogDelete = false;
              this.getGalleryimagesbyreseller();
            })
            .catch(error => {
              console.error('Delete error:', error);
              var data = error.toJSON();
              if(data.status == 400){
                this.snackbar = true;
                this.timeout = 3000;
                this.text = error.data.error.message;
              } else {
                this.snackbar = true;
                this.timeout = 3000;
                this.text = 'Delete failed. Please try again.';
              }
            });
      },
  
      editItem(item) {
        this.editedIndex = this.galleryimage.indexOf(item);
        this.editedItem = Object.assign({}, item);
        this.dialog = true;
      },
  
      close() {
        this.dialog = false;
        this.$nextTick(() => {
          this.editedItem = Object.assign({}, this.defaultItem);
          this.editedIndex = -1;
        });
      },
  
      deleteItem(item) {
        this.editedIndex = this.galleryimage.indexOf(item);
        this.editedItem = Object.assign({}, item);
        this.dialogDelete = true;
      },
  
      closeDelete() {
        this.dialogDelete = false;
        this.$nextTick(() => {
          this.editedItem = Object.assign({}, this.defaultItem);
          this.editedIndex = -1;
        });
      },
    }
  }
  </script>
