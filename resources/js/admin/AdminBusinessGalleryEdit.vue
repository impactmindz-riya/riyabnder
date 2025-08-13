<template>
  <div class="pa-2">
    <div class="row">
      <div class="col-12">
        <h4>Add Gallery Images</h4>
      </div>
    </div>
<v-dialog
    v-model="centerMsg"
    
    width="215"
  >
    <v-card class="pa-4 text-center">
      {{ centerText }}
    </v-card>
  </v-dialog>



    <v-form ref="form" v-model="valid" lazy-validation>
          <v-row>
            <v-col cols="12" md="12" class="py-0">
              <!-- <v-file-input small-chips v-model="files" accept="image/*" :rules="galleryimageRules" @change="addFiles" show-size label="Upload Gallery Image"></v-file-input> -->
             <v-file-input
                multiple
                small-chips
                v-model="files"
                accept="image/*"
                :rules="galleryimageRules"         
                @change="onFilesChange"             
                show-size
                            
                label="Upload Gallery Image"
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
<v-btn
  v-show="files.length > 0"
  class="my-2 ms-4"
  color="error"
  @click=" userdata.id ? addgalleryImagebyreseller() : addgalleryImage() "
>
  ADD IMAGE
</v-btn>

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
                    <v-btn class="cred" text @click="close">
                      Cancel
                    </v-btn>
                    <v-btn class="cred" v-if="userdata.id != null" text @click="editgalleryImagebyreseller">
                      Update
                    </v-btn>
                    <v-btn class="cred" text v-else @click="editgalleryImage">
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
                    <v-btn class="cred" text @click="closeDelete">Cancel</v-btn>
                    <v-btn  class="cred" v-if="userdata.id != null" text @click="deleteGalleryimagebyreseller">Delete</v-btn>
                    <v-btn  class="cred" v-else text @click="deleteGalleryimage">Delete</v-btn>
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
  name: 'BussinessGallery',
  components: {},
  data: () => ({
  centerMsg: false,
  existingCount: 0,
  planLimit:     0,
      centerText: '',
      centerTimeout: 2000,
    dialog: false,
    dialogDelete: false,
    singleSelect: false,
    selected: [],
    userdata: [],
     readers: [], 
    image_type: 0,
    snackbar: false,
    valid: false,
    text: '',
    editedFiles: [],
    timeout: '',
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
       uploadProgress: 0,
    loading: false,
    editUploadProgress: 0,
    editLoading: false,
    galleryimage: [],
    editedIndex: -1,
    editedItem: {
      image_title: "",
      image_description: "",
      price: "",
      new_image:"",
    },
    galleryimageRules: [
      v => !!v || 'Gallery image is required.',
    ],
  }),
  mounted() {
    this.userdata = this.user_id();
    this.addFiles();
  //   this.user_id();
    this.getGalleryimages();
      axios
    .post('/api/gallery/imagesbyadmin', { userId: this.user_id() })
    .then(({ data }) => {
      this.galleryimage  = data.gallery_images
      this.existingCount = data.gallery_images.length
      this.planLimit     = this.userdata.planImages  // however you store it
    })
    
  },
  computed:{
    formTitle() {
      return this.editedIndex === -1 ? '' : 'Edit Gallery Image Title & Description'
    },
  },
  methods: {
     showCenterMessage(msg, timeout = 2000) {
      this.centerText    = msg
      this.centerMsg     = true
      this.centerTimeout = timeout
      setTimeout(() => (this.centerMsg = false), timeout)
    },
  //   user_id() {
  //     const uid = localStorage.getItem('userData');
  //   try {
  //       return JSON.parse(uid); // Parse JSON if it's a string
  //   } catch (e) {
  //     return this.$store.state.userId;
  //   }
  // },
  user_id() {
      const url = window.location.href;
      const lastSegment = url.split('/').filter(Boolean).pop();
      return lastSegment;
    },
 onFilesChange(pickedFiles) {
  // first guard: already at your max?
  if (this.existingCount >= this.planLimit) {
    this.showCenterMessage(
      `You already have ${this.existingCount} images and your plan allows ${this.planLimit}. Upgrade to add more.`,
      3000
    )
    this.files = []
    return
  }

  // next guard: trying to push you over?
  const wouldTotal = this.existingCount + pickedFiles.length
  if (wouldTotal > this.planLimit) {
    const canAdd = this.planLimit - this.existingCount
    this.showCenterMessage(
      `You can only add ${canAdd} more image${canAdd !== 1 ? 's' : ''}. Upgrade your plan to go further.`,
      3000
    )
    this.files = []
    return
  }

  // safe to accept
  this.files = pickedFiles
  this.addFiles()
},

    addFiles() {
      this.readers = []                       // reset FileReader refs
      this.files.forEach((file, i) => {
        this.readers[i] = new FileReader()
        this.readers[i].onloadend = () => {
          const imgData = this.readers[i].result
          const imgRef = this.$refs.file[i]
          if (imgRef) imgRef.src = imgData
        }
        this.readers[i].readAsDataURL(file)
      })
    },
    getGalleryimages() {
      axios.post('/api/gallery/imagesbyadmin', { userId: this.user_id() })
          .then((resp) => {
            this.galleryimage = resp.data.gallery_images;
          })
    },
addgalleryImage() {
  this.loading = true
  this.uploadProgress = 0

  const config = {
    headers: { "Content-Type": "multipart/form-data" },
    onUploadProgress: e => {
      this.uploadProgress = e.total
        ? Math.round((e.loaded * 100) / e.total)
        : 0
    },
  }

  const payload = {
    user_id: this.user_id(),
    image_title:       this.image_title,
    image_description: this.image_description,
    image_type:        this.image_type,
    price:             this.price,
    image_url:         this.files,
  }

  axios
    .post('/api/add/business/gallery_images1', payload, config)
    .then(resp => {
      // success path, bump your count, etc.
      this.existingCount += this.files.length
      this.showCenterMessage(resp.data.message, 3000)
      this.$refs.form.reset()
      this.getGalleryimages()
    })
  .catch(err => {
      // if it’s a quota error, show your custom text:
      let custom = 'Max image limit done, upgrade plan'
      // otherwise fall back to whatever the server sent (or a generic fallback)
      const serverMsg = err.response?.data?.message
      const message = serverMsg?.includes('Quota exceeded')
        ? custom
        : (serverMsg || 'Upload failed, please try again.')
      this.showCenterMessage(message, 3000)
    })
    .finally(() => {
      this.loading = false
      this.uploadProgress = 0
    })
},
    addgalleryImagebyreseller(){
        this.loading = true;
      this.uploadProgress = 0;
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
      let data = {
        userId:this.userdata.id,
        image_title: this.image_title,
        image_description: this.image_description,
        image_type: this.image_type,
        price: this.price,
        image_url: this.files,
      };
     if (this.files.length > 0){
        axios.post('/api/reseller/add/business/gallery_images1',data, config)
            .then((resp) =>{
             
        this.showCenterMessage(resp.data.message, 3000);
              this.$refs.form.reset();
              this.getGalleryimagesbyreseller();
            })
            .catch(error => {
              // Handle the error
              var data = error.toJSON();
              if(data.status == 400){
                
             this.showCenterMessage(resp.data.message, 3000);
              }
            })
             .finally(() => {
          this.loading = false;
          this.uploadProgress = 0;
        });
      }
      this.$refs.form.validate();
    },
//     editgalleryImage(){
//     this.editLoading = true;
//       this.editUploadProgress = 0;
//    const config = {
//         headers: { "Content-Type": "multipart/form-data" },
//         onUploadProgress: (progressEvent) => {
//           if (progressEvent.total > 0) {
//             this.editUploadProgress = Math.round(
//               (progressEvent.loaded * 100) / progressEvent.total
//             );
//           } else {
//             this.editUploadProgress = 0;
//           }
//         },
//       };
//       let data = {
//         id: this.editedItem.id,
//         title: this.editedItem.image_title,
//         price: this.editedItem.price,
//         description: this.editedItem.image_description,
//       };
//       if (this.editedIndex > -1) {
//         axios.post('/api/update/image',data,config)
//             .then((resp) =>{
//               this.snackbar = true;
//               this.timeout = 3000;
//               this.text = resp.data.message;
//               this.getGalleryimages();
//               this.dialog = false;
//             })
//             .catch(error => {
//               // Handle the error
//               var data = error.toJSON();
//               if(data.status == 401){
//                 this.snackbar = true;
//                 this.timeout = 3000;
//                 this.text = error.data.error.message;
//               }
//             }) .finally(() => {
//           this.loading = false;
//           this.uploadProgress = 0;
//         });
//       }
//     },
//     editgalleryImagebyreseller(){
//         this.editLoading = true;
//       this.editUploadProgress = 0;
//    const config = {
//         headers: { "Content-Type": "multipart/form-data" },
//         onUploadProgress: (progressEvent) => {
//           if (progressEvent.total > 0) {
//             this.editUploadProgress = Math.round(
//               (progressEvent.loaded * 100) / progressEvent.total
//             );
//           } else {
//             this.editUploadProgress = 0;
//           }
//         },
//       };

//   let formData = new FormData();
//   formData.append("id", this.editedItem.id);
//   formData.append("title", this.editedItem.image_title);
//   formData.append("price", this.editedItem.price);
//   formData.append("description", this.editedItem.image_description);

//   // Append image only if a new one is selected
//   if (this.editedItem.new_image) {
//     formData.append('image', this.editedItem.new_image);
//   }

//   axios.post('/api/update/image', formData, config)
//     .then((resp) => {
//       this.snackbar = true;
//       this.timeout = 3000;
//       this.text = resp.data.message;
//       this.getGalleryimages(); // Refresh gallery images
//       this.dialog = false;
//     })
//     .catch(error => {
//       let data = error.toJSON();
//       if (data.status == 401) {
//         this.snackbar = true;
//         this.timeout = 3000;
//         this.text = error.data.error.message;
//       }
//     }) .finally(() => {
//           // 5) Reset “Edit” loading/progress state
//           this.editLoading = false;
//           this.editUploadProgress = 0;
//         });
// },
  editgalleryImagebyreseller() {
    // 1) Turn on the “Edit” spinner/progress bar
    this.editLoading = true;
    this.editUploadProgress = 0;

    // 2) Build FormData exactly as your “Add” route would expect
    const formData = new FormData();
    formData.append("id", this.editedItem.id);
    formData.append("title", this.editedItem.image_title);
    formData.append("price", this.editedItem.price);
    // If you do track description, append it too:
    formData.append("description", this.editedItem.image_description);

    // 3) If the user selected a new image, append it under “image_url”
    //     (match the same key your backend’s “add” route expects)
    if (this.editedItem.new_image) {
      formData.append("image", this.editedItem.new_image);
    }

    // 4) If you have to tell the server “I’m a reseller,” include userId
    formData.append("userId", this.userdata.id);

    // 5) Axios config with onUploadProgress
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

    // 6) Send to the exact same “update” endpoint your backend listens on

   axios.post('/api/update/image',formData,config)
      .then((resp) => {
       
     this.showCenterMessage(resp.data.message, 3000);

        // Refresh the table and close the dialog
        this.getGalleryimagesbyreseller();
        this.dialog = false;
      })
      .catch((error) => {
        const err = error.response?.data?.error?.message || "Upload failed.";
        
     this.showCenterMessage(resp.data.message, 3000);
      })
      .finally(() => {
        // 7) Turn off the “Edit” spinner/progress bar
        this.editLoading = false;
        this.editUploadProgress = 0;
      });
  },

  // If you also need a non-reseller edit, do the same under editgalleryImage():
  editgalleryImage() {
    this.editLoading = true;
    this.editUploadProgress = 0;

    const formData = new FormData();
    formData.append("id", this.editedItem.id);
    formData.append("title", this.editedItem.image_title);
    formData.append("price", this.editedItem.price);
    formData.append("description", this.editedItem.image_description);
    if (this.editedItem.new_image) {
      formData.append("image", this.editedItem.new_image);
    }

    const config = {
      headers: { "Content-Type": "multipart/form-data" },
      onUploadProgress: (e) => {
        if (e.total > 0) {
          this.editUploadProgress = Math.round((e.loaded * 100) / e.total);
        } else {
          this.editUploadProgress = 0;
        }
      },
    };
 axios.post('/api/update/image',formData,config)
    // axios
    //   .post("/api/update/business/gallery_images1", formData, config)
      .then((resp) => {
      
this.showCenterMessage(resp.data.message, 3000);

        this.getGalleryimages();
        this.dialog = false;
      })
      .catch((error) => {
        const err =
          error.response?.data?.error?.message || "Upload failed.";
   
      this.showCenterMessage(resp.data.message, 3000);
      })
      .finally(() => {
        this.editLoading = false;
        this.editUploadProgress = 0;
      });
  },
    deleteGalleryimage(){
      let data = {
        id: this.editedItem.id,
      };
      axios.post('/api/delete/image',data)
          .then((resp) =>{
           
          this.showCenterMessage(resp.data.message, 3000);
            this.dialogDelete = false;
            this.getGalleryimages();
          })
          .catch(error => {
            // Handle the error
            var data = error.toJSON();
            if(data.status == 400){
          
            this.showCenterMessage(resp.data.message, 3000);
            }
          });
    },
    deleteGalleryimagebyreseller(){
      let data = {
        id: this.editedItem.id,
        userId:this.userdata.id,
      };
      axios.post('/api/delete/image',data)
          .then((resp) =>{
          
       this.showCenterMessage(resp.data.message, 3000);
            this.dialogDelete = false;
            this.getGalleryimagesbyreseller();
          })
          .catch(error => {
            // Handle the error
            var data = error.toJSON();
            if(data.status == 400){
          
             this.showCenterMessage(resp.data.message, 3000);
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
