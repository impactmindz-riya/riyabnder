<template>
  <div class="pa-2">
    <!-- 🔴 Simple “Payment Due” banner -->
 <v-dialog v-model="showDueModal"  max-width="350px">
  <v-card>
    <v-card-title class="headline">🚨 Alert</v-card-title>
    <v-card-text>
     Payment Due, Pay To Continue.
    </v-card-text>
    <v-card-actions class="justify-end">
      <v-btn text @click="showDueModal = false">Close</v-btn>
      <!-- <v-btn color="primary" @click="goToPlans">Pay To Continue</v-btn> -->
    </v-card-actions>
  </v-card>
</v-dialog>


    <h4 class="bg-red">Billing</h4>
    <h4 class="mt-3">
      You are currently on the {{ active_user_plan.plan_description }} plan.
    </h4>
    <!-- <p>Next billing date is {{ expiration_date }}</p> -->
    <div class="row">
      <business-plans/>
    </div>
  </div>
</template>

  <script>

  import axios from "axios";
  export default {
    name: 'BusinessBilling',
    data(){
      return{
          showDueModal: false,
        active_user_plan: [],
        expiration_date: [],
      }
    },
      computed: {
    isInactive() {
      // Note: user_status is stored as a string "0"
      return this.$store.state.userData.user_status === '0';
    }
  },
    mounted() {
        if (this.isInactive) {
    this.showDueModal = true;
  }
      console.log("🗄️ Vuex userData:", this.$store.state.userData)
      this.user_id();
      this.userdata = this.user_id();
      if(this.userdata.id != null){
        this.getPlansbyreseller();
      }else{
        this.getPlans();
      }

    },
    methods:{
      user_id() {
        const uid = localStorage.getItem('userId');
        try{
             return JSON.parse(uid);
        }
        catch(e)
        {
          return this.$store.state.userId;
        }
      },
      getPlans(){
        axios.get('/api/businesses/active/plan')
            .then((resp) =>{
              this.active_user_plan = resp.data.active_plan;
              this.expiration_date = resp.data.expiration_date;
            })
      },
      getPlansbyreseller(){
        axios.post('/api/businesses/active/planbyreseller',{userId:this.userdata.id})
            .then((resp) =>{
              this.active_user_plan = resp.data.active_plan;
              this.expiration_date = resp.data.expiration_date;
            })
      },
    }
  }
  </script>
