import math
from turtle import speed, bgcolor, goto, color, done

def hearta(k):
    return 15 * math.sin(k) ** 3

def heartb(k):
    return (
        12 * math.cos(k)
        - 5 * math.cos(2 * k)
        - 2 * math.cos(3 * k)
        - math.cos(4 * k)
    )
    
speed(10)
bgcolor("black")
color("pink")

for i in range(360):
    goto(hearta(i) * 20, heartb(i) * 20)
    goto(0,0)
    
done()