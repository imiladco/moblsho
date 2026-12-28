# Elementor data for the site-wide header and footer templates (inner-page look).
import json,secrets
nid=lambda:secrets.token_hex(4)[:7]
def dim(t=0,b=0,x=0): return {'unit':'px','top':str(t),'right':str(x),'bottom':str(b),'left':str(x),'isLinked':False}
def widget(t,s): return {'id':nid(),'elType':'widget','widgetType':t,'settings':s,'elements':[]}
def section(els,full=False,top=0,bottom=0):
    gap={'unit':'px','size':0,'column':'0','row':'0','isLinked':True}
    s={'content_width':'full' if full else 'boxed','flex_gap':gap,'padding':dim(top,bottom,0 if full else 20),'padding_mobile':dim(min(top,36),min(bottom,36),0 if full else 16)}
    if not full: s['boxed_width']={'unit':'px','size':1320}
    return {'id':nid(),'elType':'container','settings':s,'elements':els,'isInner':False}
def link(u): return {'url':u}
menu=[{'_id':nid(),'text':t,'link':link(u),'active':'yes' if i==0 else ''} for i,(t,u) in enumerate([('خدمات ما','/#services'),('تعرفه ها','/#order'),('حوزه کاری','/#coverage'),('نظرات مشتریان','/#testimonials'),('وبلاگ','/blog/'),('تماس با ما','/contact-us/')])]
header=[section([widget('ms-header',{'variant':'light','menu':menu,'order_link':link('/#order')})],full=True)]
footer=[section([widget('ms-cta',{})],top=80),
 section([widget('ms-footer',{'variant':'dark',
   'col1':'خدمات ما | /#services\nتعرفه ها | /#order\nحوزه های کاری | /#coverage\nسفارش آنلاین | /#order',
   'col2':'سوالات متداول | /#faq\nبازگشت کالا | #\nشرایط استفاده | #\nحریم خصوصی | #',
   'copy':'تمامی حقوق مادی و معنوی برای این سایت محفوظ می باشد'})],full=True)]
json.dump({'header':header,'footer':footer},open('theme.json','w'),ensure_ascii=False)
