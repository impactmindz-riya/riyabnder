      <template>
        <div class="cmsp py-3">
          <div class="text-center mt-2">
            <a href="#" class="cred text-decoration-underline">Custom Payment</a>
          </div>

          <div class="container my-4">
            <div class="row cmsplan g-5 justify-content-center">

              <!-- loop over plans -->
              <div 
                v-for="plan in plans" 
                :key="plan.id" 
                class="col-12 col-md-4 d-flex"
              >
                <div class="base card shadow-sm rounded-3 w-100">

                  <!-- header bar -->
                  <div class="mtitle text-center py-2">
                    {{ plan.plan_description }}
                  </div>

                  <!-- price -->
                  <div class="text-center fw-bold mprice py-2">
                    {{ plan.plan_price === 0 
                        ? 'FREE 0' 
                        : `INR : ${plan.plan_price}` 
                    }}
                  </div>

                  <!-- features list -->
                  <b-list-group flush class="px-2">
                    <b-list-group-item
                      v-for="feature in planFeatures(plan)"
                      :key="feature.label"
                      class="d-flex align-items-center justify-content-between"
                    >
                      <div>
                        <b-icon 
                          :icon="feature.icon" 
                          :variant="feature.color" 
                          class="me-2" 
                        />
                        {{ feature.label }}
                      </div>
                      <div><b>{{ feature.qty > 0 ? feature.qty : 'No' }}</b></div>
                    </b-list-group-item>
                  </b-list-group>

                  <!-- footer button -->
                  <div class="card-footer bg-transparent text-center">
                    <button
                      v-if="ulogged === 1"
                      class="btn btn-outline-primary w-75"
                    >BUY NOW</button>

                    <template v-else>
                      <button 
                        v-if="!active_user_plan.plan_id" 
                        class="btn btn-outline-primary w-75"
                      >BUY NOW</button>

                      <button 
                        v-else-if="active_user_plan.plan_id === plan.id"
                        class="btn btn-primary w-75 text-white"
                      >ACTIVE PLAN</button>

                      <button 
                        v-else 
                        class="btn btn-outline-primary w-75"
                      >BUY NOW</button>
                    </template>
                  </div>

                </div>
              </div>
              <!-- /plans -->

            </div>
          </div>
        </div>
      </template>

      <script>
      import axios from "axios";

      export default {
        name: "BusinessPlans",
        data() {
          return {
            plans: [],
            active_user_plan: {},
            ulogged: 1,
          };
        },
        mounted() {
          const user = this.$store.state.userId;
          if (user) {
            this.ulogged = 2;
            this.getPlansByReseller(user);
          } else {
            this.ulogged = 3;
            this.getPublicPlans();
          }
          this.getAllPlans();
        },
        methods: {
          planFeatures(plan) {
            // build exactly your feature order:
            return [
              { label: "Images", qty: plan.images,         icon: plan.images > 0 ? "check2-square" : "x-circle", color: plan.images > 0 ? "success" : "danger" },
              { label: "Hot Deals", qty: plan.hot_deals,   icon: plan.hot_deals > 0 ? "check2-square" : "x-circle", color: plan.hot_deals > 0 ? "success" : "danger" },
              { label: "Sales", qty: plan.sale,            icon: plan.sale > 0 ? "check2-square" : "x-circle", color: plan.sale > 0 ? "success" : "danger" },
              { label: "Jobs", qty: plan.jobs,             icon: plan.jobs > 0 ? "check2-square" : "x-circle", color: plan.jobs > 0 ? "success" : "danger" },
              { label: "Videos", qty: plan.video,          icon: plan.video > 0 ? "check2-square" : "x-circle", color: plan.video > 0 ? "success" : "danger" },
              { label: "Home Page Banner", qty: plan.home_page_banner, icon: plan.home_page_banner > 0 ? "check2-square" : "x-circle", color: plan.home_page_banner > 0 ? "success" : "danger" },
              { label: "Featured City", qty: plan.featured_city,       icon: plan.featured_city > 0 ? "check2-square" : "x-circle", color: plan.featured_city > 0 ? "success" : "danger" },
              { label: "Featured Category", qty: plan.featured_category, icon: plan.featured_category > 0 ? "check2-square" : "x-circle", color: plan.featured_category > 0 ? "success" : "danger" },
              // expiry last
              { label: "Expires In (days)", qty: plan.plan_expiry, icon: "hourglass-split", color: "primary" },
            ];
          },
          getAllPlans() {
            axios.get("/api/plans")
              .then(resp => {
                this.plans = resp.data.plans;
              });
          },
          getPublicPlans() {
            axios.get("/api/businesses/billing/plan")
              .then(resp => {
                this.plans = resp.data.plans;
                this.active_user_plan = resp.data.active_user_plan || {};
              });
          },
          getPlansByReseller(userId) {
            axios.post("/api/businesses/billing/planbyreseller", { userId })
              .then(resp => {
                this.plans = resp.data.plans;
                this.active_user_plan = resp.data.active_user_plan || {};
              });
          },
        }
      };
      </script>

      <style scoped>
      .base {
        border: 1px solid #dee2e6;
        display: flex;
        flex-direction: column;
      }
      .mtitle {
        background: #f8f9fa;
        font-weight: 600;
      }
      .mprice {
        background: #fff;
      }
      .card-footer {
        border-top: 1px solid #dee2e6;
      }
      </style>
