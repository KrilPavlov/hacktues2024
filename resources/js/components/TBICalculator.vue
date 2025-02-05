<template>
    <div id="tbi_box" :class="tbiClass">
        <div class="modal-content">
            <div id="tbi_body" class="modal-body">
                <div class="tbi_PopUp_Detailed_v1">
                    <div class="tbi_Mask">
                        <img
                            src="https://tbibank.support/calculators/assets/img/tbi1.png"
                            class="tbi_header"
                        />
                        <p class="tbi_product_name" id="tbi_product_name"></p>
                        <div class="tbi_body_panel">
                            <div class="tbi_body_panel_left">
                                <div class="tbi_txt_left">
                                    Цена на стоките /лв./
                                </div>
                            </div>
                            <div class="tbi_body_panel_right">
                                <input
                                    type="text"
                                    class="tbi_txt_right"
                                    name="price_input"
                                    readonly="readonly"
                                    v-model="finalPrice"
                                />
                            </div>
                        </div>
                        <div class="tbi_body_panel">
                            <div class="tbi_body_panel_left">
                                <div class="tbi_txt_left">
                                    Срок на кредита /м./
                                </div>
                            </div>
                            <div class="tbi_body_panel_right">
                                <select
                                    v-model="selectedMonth"
                                    class="tbi_txt_right"
                                >
                                    <option
                                        v-for="(item, index) in schemes"
                                        :key="index"
                                        :value="item.months"
                                        v-text="index + ' месеца'"
                                    ></option>
                                </select>
                            </div>
                        </div>
                        <div class="tbi_body_panel">
                            <div class="tbi_body_panel_check">
                                <div>
                                    <input
                                        type="checkbox"
                                        class="tbi_checkbox"
                                        v-model="isDownPaymentEnabled"
                                        title="Ако искате да използвате полето за Първоначална Вноска, моля отбележете тази отметка!"
                                    />
                                    <div class="tbi_checkmark"></div>
                                </div>
                            </div>
                            <div class="tbi_body_panel_left_check">
                                <label
                                    for="tbi_parva_chec"
                                    class="tbi_txt_left_check"
                                    >Първоначална вноска към търговеца</label
                                >
                            </div>
                            <div class="tbi_body_panel_right">
                                <input
                                    class="tbi_txt_right"
                                    :readonly="!isDownPaymentEnabled"
                                    type="text"
                                    name="parva_input"
                                    v-model="downPayment"
                                />
                            </div>
                        </div>
                        <input type="hidden" id="taksa_input" value="0" />
                        <div class="tbi_body_panel">
                            <div class="tbi_body_panel_row"></div>
                        </div>
                        <div class="tbi_body_panel">
                            <div class="tbi_body_panel_left_bottom">
                                <div class="tbi_txt_panel">
                                    <div class="tbi_txt_panel_row">
                                        <div class="tbi_body_panel_check">
                                            <input
                                                type="checkbox"
                                                class="tbi_checkbox"
                                                id="uslovia"
                                                v-model="mainChecked"
                                                @change="toggleCheckboxes"
                                            />
                                            <div class="tbi_checkmark"></div>
                                        </div>
                                        <div class="tbi_txt_panel_txt">
                                            <label
                                                for="uslovia"
                                                class="tbi_txt_panel_txt_label"
                                            >
                                                Приемам общите условия&nbsp;
                                            </label>
                                            <div
                                                class="tbi_link"
                                                @click="toggleDetails"
                                            >
                                                {{
                                                    showDetails
                                                        ? "/скрий/ ▼"
                                                        : "/подробно/ ▲"
                                                }}
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Детайли -->
                                    <div v-if="showDetails">
                                        <div
                                            v-for="(
                                                label, key
                                            ) in checkboxLabels"
                                            :key="key"
                                            class="tbi_txt_panel_row"
                                        >
                                            <div class="tbi_body_panel_check">
                                                <input
                                                    type="checkbox"
                                                    class="tbi_checkbox"
                                                    v-model="checkboxes[key]"
                                                />
                                                <div
                                                    class="tbi_checkmark"
                                                ></div>
                                            </div>
                                            <div class="tbi_txt_panel_txt">
                                                <label
                                                    :for="key"
                                                    class="tbi_txt_panel_txt_label"
                                                >
                                                    {{ label }}
                                                    <a
                                                        href="https://tbibank.support/calculators/assets/img/iskane_tbi.pdf"
                                                        class="tbi_link"
                                                        title="ЗАЯВЛЕНИЕ-ДЕКЛАРАЦИЯ ЗА УСТАНОВЯВАНЕ НА ДОГОВОРНИ ОТНОШЕНИЯ."
                                                        target="_blank"
                                                    >
                                                        &nbsp;/Прочети подробно
                                                        тук/
                                                    </a>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tbi_btn_panel" v-if="isForm">
                                    <!-- Бутон -->
                                    <div
                                        class="tbi_btn_next"
                                        id="buy_tbicredit"
                                        :style="{
                                            backgroundColor: mainChecked
                                                ? '#ff6600'
                                                : '#FFB482',
                                        }"
                                        @click="sendTbiForm();"
                                    >
                                        ПРОДЪЛЖИ
                                    </div>
                                    <div
                                        class="tbi_btn_cancel"
                                        id="back_tbicredit"
                                        @click="closeTbiBox();"
                                    >
                                        ОТКАЖИ
                                    </div>
                                </div>
                            </div>
                            <input
                                class="tbi_meseca"
                                name="leasing_month"
                                type="hidden"
                                v-model="selectedMonth"
                            />
                            <div class="tbi_body_panel_right_bottom">
                                <div class="tbi_mesecna_panel">
                                    <div class="tbi_mesecna_txt">
                                        Месечна вноска /лв./
                                    </div>
                                    <div>
                                        <input
                                            class="tbi_mesecna_price"
                                            type="text"
                                            v-model="monthlyPayment"
                                        />
                                    </div>
                                </div>
                                <div class="tbi_sumi_panel">
                                    <div class="tbi_kredit_panel">
                                        <div class="tbi_sumi_txt">
                                            Общ размер на кредита
                                        </div>
                                        <div>
                                            <input
                                                class="tbi_sumi_price"
                                                type="text"
                                                name="obshto_input"
                                                readonly="readonly"
                                                v-model="
                                                    currMonthScheme.totalCreditAmount
                                                "
                                            />
                                        </div>
                                        <div class="tbi_sumi_txt">лв.</div>
                                    </div>
                                    <div class="tbi_dalzima_panel">
                                        <div class="tbi_sumi_txt">
                                            Обща дължима сума
                                        </div>
                                        <div>
                                            <input
                                                class="tbi_sumi_price"
                                                type="text"
                                                name="obshtozaplashtane_input"
                                                readonly="readonly"
                                                v-model="
                                                    currMonthScheme.totalRepaymentAmount
                                                "
                                            />
                                        </div>
                                        <div class="tbi_sumi_txt">лв.</div>
                                    </div>
                                </div>
                                <input
                                    type="hidden"
                                    name="comment"
                                    id="comment"
                                    value=""
                                />
                                <div class="tbi_sumi_panel">
                                    <div class="tbi_kredit_panel">
                                        <div class="tbi_sumi_txt">ГПР</div>
                                        <div>
                                            <input
                                                class="tbi_sumi_price"
                                                type="text"
                                                name="gpr_input"
                                                id="gpr_input"
                                                readonly="readonly"
                                                v-model="currMonthScheme.glp"
                                            />
                                        </div>
                                        <div class="tbi_sumi_txt">%</div>
                                    </div>
                                    <div class="tbi_dalzima_panel">
                                        <div class="tbi_sumi_txt">ГЛП</div>
                                        <div>
                                            <input
                                                class="tbi_sumi_price"
                                                type="text"
                                                name="glp_input"
                                                id="glp_input"
                                                readonly="readonly"
                                                v-model="currMonthScheme.APR"
                                            />
                                        </div>
                                        <div class="tbi_sumi_txt">%</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tbi_body_panel_footer">
                            <div class="tbi_body_panel_left">
                                <div class="tbi_txt_footer">
                                    <a
                                        target="_blank"
                                        class="tbi_link_footer"
                                        href="https://tbibank.support/calculators/assets/img/TBI_zivot.pdf"
                                        >Информация за защита на кредита</a
                                    >&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a
                                        target="_blank"
                                        class="tbi_link_footer"
                                        href="https://tbibank.support/procedure.php"
                                        >Процедури за онлайн покупка</a
                                    >
                                </div>
                            </div>
                            <!-- <div class="tbi_body_panel_right">
                                <div class="tbi_txt_footer">C.C.Ver. 2.2.3</div>
                            </div> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    props: {
        itemId: {
            type: Number,
            required: false,
        },
        finalPrice: {
            type: String,
            required: true,
        },
        monthlyPayment: {
            type: Number,
            required: false,
        },
        isForm: {
            type: Boolean,
            required: false,
            default: true
        },
        tbiClass: {
            type: String,
            required: false,
            default: 'modal'
        }
    },
    data() {
        return {
            selectedMonth: 12,
            vnoska: 0,
            schemes: [],
            downPayment: "0.00",
            isDownPaymentEnabled: false,
            currMonthScheme: [],
            mainChecked: false,
            showDetails: false,
            checkboxes: {
                uslovia1: false,
                uslovia2: false,
                uslovia3: false,
            },
            checkboxLabels: {
                uslovia1:
                    "Давам изричното си съгласие, по смисъла на чл. 6 от Регламента...",
                uslovia2:
                    "Давам изричното си съгласие Банката да изисква, получава...",
                uslovia3:
                    "Давам изричното си съгласие да ми бъдат изпращани писма с рекламно съдържание...",
            },
            showTbiCalculator: true
        };
    },
    watch: {
        isDownPaymentEnabled(newValue) {
            if (!newValue) {
                this.downPayment = 0.0;
            }
        },
        selectedMonth: {
            handler(newv) {
                this.setMonthScheme();
            },
        },
        schemes: {
            handler(newv) {
                this.setMonthScheme();
            },
        },
        currMonthScheme: {
            handler(newv) {
                this.monthlyPayment = newv.installmentAmount;
            },
        },
        downPayment: {
            handler(newv) {
                this.getSchemes();
            },
        },
        finalPrice: {
            handler(newv) {
                this.initData();
            },
        }
    },
    created() {
        this.initData();
    },
    methods: {
        async initData() {
            await this.getSchemes();
        },
        closeTbiBox() {
            this.$emit("close");
        },

        async getSchemes() {
            let dataToSend = {
                item_id: this.itemId,
                price: this.finalPrice - this.downPayment,
            };
            try {
                let response = await axios.post(
                    "/product/tbi-schemes",
                    dataToSend
                );
                this.schemes = response.data.data;
            } catch (error) {
                console.error("Грешка при изпращането:", error);
            }
        },
        setMonthScheme() {
            if (this.schemes) {
                this.currMonthScheme = this.schemes[this.selectedMonth];
            }
        },
        toggleCheckboxes() {
            for (const key in this.checkboxes) {
                this.checkboxes[key] = this.mainChecked;
            }
        },
        toggleDetails() {
            this.showDetails = !this.showDetails;
        },
        async sendTbiForm() {
            let dataToSend = {
                item_id: this.itemId,
                accessoriesId: null,
                itemPrice: this.finalPrice,
                downPayment: this.downPayment,
                characteristicId: null,
                month: this.selectedMonth
            };
            try {
                let response = await axios.post(
                    "/product//tbi/form-submit",
                    dataToSend
                );
                if(response.data.success){
                    window.location.href = response.data.link;
                }
            } catch (error) {
                console.error("Грешка при изпращането:", error);
            }
        }
    },
};
</script>
