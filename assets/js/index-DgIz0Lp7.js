import{a3 as k,u as b,o as g,h as B,H as M,A as P,aY as x,_ as C,T as m,L as o,M as i,U as R,a6 as $,W as t,X as a,ai as y,aj as h}from"./index-BswDaA77.js";const w=k({__name:"index",setup(f,{expose:s}){s();const{t:l}=b(),e=g(),r=B([{title:l("betAmounts"),body:[]},{title:l("rewordPercent"),body:[]}]),d=async()=>{const c=await P(x());c&&c.data.map(p=>(r[0].body.push(p.lotteryAmount+""),r[1].body.push(p.exchange_Rate*1e3*100/1e3+"%"),p))};M(()=>{d()});function _(){e.back()}const n={$t:l,router:e,pointRule:r,getProductRules:d,onClick:_,toBet:()=>{sessionStorage.setItem("clickedGameType","lottery"),e.push({path:"/"})}};return Object.defineProperty(n,"__isScriptSetup",{enumerable:!1,value:!0}),n}}),A={class:"pointMall-rule__container content"},N={class:"pointMall-rule__container-pointRule"},S={class:"pointMall-rule__container-pointRule__title"},j={class:"pointMall-rule__container-pointRule__body"},I={class:"toBet"};function L(f,s,l,e,r,d){const _=m("NavBar"),v=m("van-icon");return o(),i("div",A,[R(_,{title:e.$t("pointsRule"),"left-arrow":"",onClickLeft:e.onClick},null,8,["title"]),$(` <div class="pointMall-rule__container-claimRule">
			<div class="pointMall-rule__container-claimRule__title">1.{{ $t('claimPoints') }}</div>
			<div class="pointMall-rule__container-claimRule__body">
				<div>{{ $t('descRules1') }}</div>
				<div>
					<p>{{ $t('inviteFriends') }}</p>
					<p>{{ $t('earnPoints') }}</p>
				</div>
				<div @click="router.push({ path: '/main/InvitationBonus' })">
					<span> {{ $t('toClaim') }} </span>
					<van-icon name="upgrade" />
				</div>
			</div>
		</div> `),t("div",N,[t("div",S,a(e.$t("bonusPoints")),1),t("div",j,[t("div",null,a(e.$t("descRules2")),1),t("div",null,[(o(!0),i(y,null,h(e.pointRule,(n,c)=>(o(),i("div",{key:c},[t("p",null,a(n.title),1),(o(!0),i(y,null,h(n.body,u=>(o(),i("li",{key:u},a(u),1))),128))]))),128))]),t("div",{onClick:s[0]||(s[0]=n=>e.toBet())},[t("span",I,a(e.$t("goBetting")),1),R(v,{name:"upgrade",color:"#D23838"})])])])])}const D=C(w,[["render",L],["__scopeId","data-v-26d63714"],["__file","/home/jenkins/agent/workspace/AR101-Pages-india-shreewin/h5/src/views/activity/PointMall/Rules/index.vue"]]);export{D as default};
