import json,itertools,sys
ids=itertools.count(0x5a10000)
nid=lambda:'%x'%next(ids)
def dim(t=0,b=0,l=0,r=0): return {'unit':'px','top':str(t),'right':str(r),'bottom':str(b),'left':str(l),'isLinked':False}
def widget(t,s=None): return {'id':nid(),'elType':'widget','widgetType':t,'settings':s or {},'elements':[]}
def section(els,bg=None,top=0,bottom=0,full=False,gap=0,anchor=None,mt=None,mb=None):
    s={'content_width':'full' if full else 'boxed','flex_gap':{'unit':'px','size':gap,'column':str(gap),'row':str(gap),'isLinked':True},
       'padding':dim(top,bottom,0 if full else 20,0 if full else 20),
       'padding_mobile':dim(min(top,36),min(bottom,36),0 if full else 16,0 if full else 16),
       'flex_gap_mobile':{'unit':'px','size':min(gap,20),'column':str(min(gap,20)),'row':str(min(gap,20)),'isLinked':True}}
    if not full: s['boxed_width']={'unit':'px','size':1320}
    if bg: s.update(background_background='classic',background_color=bg)
    if anchor: s['_element_id']=anchor
    return {'id':nid(),'elType':'container','settings':s,'elements':els,'isInner':False}
def head(icon,title,**k): return widget('ms-heading',dict(icon=icon,title=title,**k))
page=[
 section([widget('ms-header'),widget('ms-hero')],bg='#072AC8',full=True),
 section([head('why-scale','چرا باید مبل شو را انتخاب کنید؟'),widget('ms-features')],top=125,bottom=90,gap=68),
 section([head('compare','تفاوت را با چشم\nخود ببینید',layout='split',text='از لکه‌ها و آلودگی‌ها تا پاکیزگی دوباره؛ نتیجه شست‌وشوی تخصصی مبل‌شو را مقایسه کنید',more='همه نمونه ها',more_link={'url':'/%D9%86%D9%85%D9%88%D9%86%D9%87-%DA%A9%D8%A7%D8%B1-%D9%87%D8%A7/'}),widget('ms-before-after')],bg='#DCECF6',top=96,bottom=124,gap=73,anchor='samples'),
 section([head('toolbox','تمامی خدمات مبل شو',text='از لکه‌ها و آلودگی‌ها تا پاکیزگی دوباره؛ نتیجه شست‌وشوی تخصصی مبل‌شو را مقایسه کنید',color_icon='#05AAE3'),widget('ms-services')],top=128,bottom=95,gap=48,anchor='services'),
 section([head('scale-light','مقایسه تجهیزات حرفه‌ای، متناسب با نیاز شما',text='انتخاب بهترین گزینه با مقایسه آنی ویژگی های دستگاه های شستشو',color_title='#FFFFFF',color_muted='#8F9FE8',color_icon='#05AAE3'),widget('ms-compare')],bg='#072AC8',top=88,bottom=124,gap=48),
 section([head('quote','از زبان مشتریان مبل‌شو',text='تجربه مشتریان و مجموعه‌هایی که خدمات تخصصی مبل‌شو را انتخاب کرده‌اند.',color_icon='#2DCA87'),widget('ms-testimonials')],top=93,bottom=77,gap=50,anchor='testimonials'),
 section([head('handshake','مورد اعتماد سازمان ها و برند ها',color_icon='#2DCA87'),widget('ms-brands')],bg='#EEFBF5',top=70,bottom=130,gap=60),
 section([head('map','آماده برای ارائه خدمات',text='منطقه خود را روی نقشه انتخاب کنید و از پوشش خدمات تخصصی شست‌وشوی مبل‌شو در محل خود مطلع شوید.'),widget('ms-coverage')],top=95,bottom=95,gap=40,anchor='coverage'),
 section([head('faq','پاسخ به سوالات متداول شما',text='هر آنچه پیش از ثبت سفارش و دریافت خدمات شست‌وشو باید بدانید.'),widget('ms-faq')],bg='#F4F6FB',top=90,bottom=88,gap=48,anchor='faq'),
 section([head('cart-blue','سفارش آنلاین',light='، در چند قدم ساده',text='انتخاب بهترین گزینه با مقایسه آنی ویژگی های دستگاه های شستشو'),widget('ms-order')],top=90,bottom=40,gap=40,anchor='order'),
 section([widget('ms-cta')],top=60,bottom=0),
 section([widget('ms-footer')],full=True),
]
json.dump(page,open('home.json','w'),ensure_ascii=False)
